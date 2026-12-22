import { useMemo, useState, useEffect } from 'react';
import { ArrowRight, HelpCircle, Search, Send, Trash2, MessageSquare } from 'lucide-react';
import type { TranslationKey } from '@/lib/i18n';
import { LocalLink, useLocale } from '@/lib/i18n';
import { usePageMeta } from '@/lib/seo';
import { usePublicSite } from '@/components/PublicLayout';
import { PageHero } from '@/components/PageHero';
import { FaqAccordion } from '@/components/FaqAccordion';
import { EmptyState } from '@/components/EmptyState';
import { CtaBand } from '@/components/CtaBand';

const categories = [
  'general',
  'study',
  'student-visa',
  'work-visa',
  'immigration',
  'pricing',
  'payments',
] as const;

interface UserFaqQuestion {
  id: number;
  name: string;
  question: string;
  answer: string | null;
  published: boolean;
  created_at: string;
  parent_id: number | null;
  is_answer: boolean;
  category?: string;
  replies?: UserFaqQuestion[];
}

export function FaqPage() {
  const site = usePublicSite();
  const { t, locale } = useLocale();
  const [category, setCategory] = useState<string>('all');
  const [search, setSearch] = useState('');
  const [showQuestionForm, setShowQuestionForm] = useState(false);
  const [questionForm, setQuestionForm] = useState({ name: '', question: '', category: 'general' });
  const [submitting, setSubmitting] = useState(false);
  const [submitSuccess, setSubmitSuccess] = useState(false);
  const [userQuestions, setUserQuestions] = useState<UserFaqQuestion[]>([]);
  const [replyForm, setReplyForm] = useState<{ [key: number]: string }>({});
  const [replyingTo, setReplyingTo] = useState<number | null>(null);

  usePageMeta({
    title: locale === 'fa' ? 'پرسش‌های متداول' : 'Frequently Asked Questions',
    description: t('faq.intro'),
    image: '/images/consultation.jpg',
    jsonLd: {
      '@context': 'https://schema.org',
      '@type': 'FAQPage',
      mainEntity: site.faqs.slice(0, 8).map((faq) => ({
        '@type': 'Question',
        name: locale === 'fa' ? faq.question_fa : faq.question_en,
        acceptedAnswer: {
          '@type': 'Answer',
          text: locale === 'fa' ? faq.answer_fa : faq.answer_en,
        },
      })),
    },
  });

  const filtered = useMemo(() => {
    return site.faqs.filter((faq) => {
      const haystack = `${faq.question_en} ${faq.question_fa} ${faq.answer_en} ${faq.answer_fa}`.toLowerCase();
      return (
        (category === 'all' || faq.category === category) &&
        (!search || haystack.includes(search.toLowerCase()))
      );
    });
  }, [site.faqs, category, search]);

  const filteredUserQuestions = useMemo(() => {
    return userQuestions.filter((q) => {
      const haystack = `${q.question} ${q.answer || ''}`.toLowerCase();
      return (
        (category === 'all' || q.category === category || !q.category) &&
        (!search || haystack.includes(search.toLowerCase()))
      );
    });
  }, [userQuestions, category, search]);

  const handleSubmitQuestion = async (e: React.FormEvent) => {
    e.preventDefault();
    setSubmitting(true);

    try {
      const response = await fetch('/api/public/faq-question', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(questionForm),
      });

      if (response.ok) {
        setSubmitSuccess(true);
        setQuestionForm({ name: '', question: '', category: 'general' });
        setTimeout(() => {
          setSubmitSuccess(false);
          setShowQuestionForm(false);
        }, 3000);
        // Refresh questions
        fetch('/api/public/faq-questions')
          .then(res => res.json())
          .then(data => setUserQuestions(data.items || []));
      } else {
        alert(locale === 'fa' ? 'خطا در ارسال سوال' : 'Error submitting question');
      }
    } catch (error) {
      console.error('Error submitting question:', error);
      alert(locale === 'fa' ? 'خطا در ارسال سوال' : 'Error submitting question');
    } finally {
      setSubmitting(false);
    }
  };

  const handleSubmitReply = async (parentId: number) => {
    const replyText = replyForm[parentId];
    if (!replyText.trim()) return;

    setReplyingTo(parentId);

    try {
      const response = await fetch('/api/public/faq-question', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          name: 'Anonymous',
          question: replyText,
          parent_id: parentId,
        }),
      });

      if (response.ok) {
        setReplyForm(prev => ({ ...prev, [parentId]: '' }));
        // Refresh questions
        fetch('/api/public/faq-questions')
          .then(res => res.json())
          .then(data => setUserQuestions(data.items || []));
      } else {
        alert(locale === 'fa' ? 'خطا در ارسال پاسخ' : 'Error submitting reply');
      }
    } catch (error) {
      console.error('Error submitting reply:', error);
      alert(locale === 'fa' ? 'خطا در ارسال پاسخ' : 'Error submitting reply');
    } finally {
      setReplyingTo(null);
    }
  };

  // Fetch user-submitted questions
  useEffect(() => {
    fetch('/api/public/faq-questions')
      .then(res => res.json())
      .then(data => {
        setUserQuestions(data.items || []);
      })
      .catch(err => {
        console.error('Error fetching user questions:', err);
      });
  }, []);

  return (
    <>
      <PageHero
        eyebrow={t('faq.eyebrow')}
        title={t('faq.title')}
        intro={t('faq.intro')}
        image="/images/consultation.jpg"
        breadcrumbs={[{ label: t('nav.faq') }]}
      />

      <section className="section">
        <div className="shell grid gap-8 lg:grid-cols-[260px_minmax(0,1fr)]">
          <aside>
            <div className="detail-sidebar">
              <label className="relative block">
                <span className="sr-only">{t('faq.search')}</span>
                <Search size={15} className="pointer-events-none absolute start-3 top-1/2 -translate-y-1/2 text-[#8fa1b5]" />
                <input
                  className="input !ps-9"
                  placeholder={t('faq.search')}
                  value={search}
                  onChange={(event) => setSearch(event.target.value)}
                />
              </label>
              <div className="mt-4 grid gap-1.5">
                <button
                  type="button"
                  className={`flex items-center justify-between rounded-lg px-3 py-2.5 text-start text-[0.77rem] transition ${
                    category === 'all' ? 'bg-navy text-white' : 'text-[#526980] hover:bg-white'
                  }`}
                  onClick={() => setCategory('all')}
                  aria-pressed={category === 'all'}
                >
                  {t('common.all')}
                  <span className="text-[0.65rem] opacity-60">{site.faqs.length + userQuestions.length}</span>
                </button>
                {categories.map((item) => {
                  const faqCount = site.faqs.filter((faq) => faq.category === item).length;
                  const userQuestionCount = userQuestions.filter((q) => q.category === item).length;
                  const totalCount = faqCount + userQuestionCount;
                  return (
                    <button
                      type="button"
                      key={item}
                      className={`flex items-center justify-between rounded-lg px-3 py-2.5 text-start text-[0.77rem] transition ${
                        category === item ? 'bg-navy text-white' : 'text-[#526980] hover:bg-white'
                      }`}
                      onClick={() => setCategory(item)}
                      aria-pressed={category === item}
                    >
                      {t(`faq.${item}` as TranslationKey)}
                      <span className="text-[0.65rem] opacity-60">{totalCount}</span>
                    </button>
                  );
                })}
              </div>
              <div className="mt-5 rounded-xl bg-navy p-5 text-white">
                <HelpCircle size={19} className="text-orange" />
                <h2 className="mt-3 font-display text-[0.95rem] font-bold text-white">{t('faq.ctaTitle')}</h2>
                <p className="mt-2 text-[0.7rem] leading-6 text-white/55">{t('faq.ctaBody')}</p>
                <LocalLink to="/contact" className="mt-4 inline-flex items-center gap-1.5 text-[0.72rem] font-semibold text-orange">
                  {t('nav.contact')} <ArrowRight size={12} className="rtl:rotate-180" />
                </LocalLink>
              </div>
            </div>
          </aside>

          <div className="card self-start px-6 md:px-8">
            {/* Official FAQs Section */}
            {filtered.length > 0 && (
              <>
                <FaqAccordion items={filtered} />
              </>
            )}

            {/* User Questions Section (Comment-like) */}
            {filteredUserQuestions.length > 0 && (
              <div className="mt-8 border-t border-gray-200 pt-8">
                <h3 className="mb-4 flex items-center gap-2 text-lg font-semibold text-gray-900">
                  <MessageSquare size={20} className="text-orange" />
                  {locale === 'fa' ? 'سوالات کاربران' : 'User Questions'}
                </h3>
                <div className="space-y-4">
                  {filteredUserQuestions.map((q) => (
                    <div key={q.id} className="rounded-lg bg-gray-50 p-4">
                      <div className="mb-2 flex items-start justify-between">
                        <div>
                          <span className="font-medium text-gray-900">{q.name}</span>
                          <span className="ml-2 text-xs text-gray-500">
                            {new Date(q.created_at).toLocaleDateString()}
                          </span>
                          {q.category && (
                            <span className="ml-2 inline-flex items-center rounded-full bg-orange-100 px-2 py-0.5 text-xs font-medium text-orange-800">
                              {t(`faq.${q.category}` as TranslationKey) || q.category}
                            </span>
                          )}
                        </div>
                      </div>
                      <p className="text-gray-700">{q.question}</p>
                      
                      {/* Replies */}
                      {q.replies && q.replies.length > 0 && (
                        <div className="mt-3 space-y-2 pl-4 border-l-2 border-gray-300">
                          {q.replies.map((reply) => (
                            <div key={reply.id} className="rounded-lg bg-white p-3 text-sm">
                              <div className="mb-1 flex items-center gap-2">
                                <span className="font-medium text-gray-900">{reply.name}</span>
                                <span className="text-xs text-gray-500">
                                  {new Date(reply.created_at).toLocaleDateString()}
                                </span>
                              </div>
                              <p className="text-gray-600">{reply.question}</p>
                            </div>
                          ))}
                        </div>
                      )}

                      {/* Reply Form */}
                      <div className="mt-3 flex gap-2">
                        <input
                          type="text"
                          value={replyForm[q.id] || ''}
                          onChange={(e) => setReplyForm({ ...replyForm, [q.id]: e.target.value })}
                          placeholder={locale === 'fa' ? 'پاسخ خود را بنویسید...' : 'Write your reply...'}
                          className="input flex-1"
                        />
                        <button
                          type="button"
                          onClick={() => handleSubmitReply(q.id)}
                          disabled={replyingTo === q.id || !replyForm[q.id]?.trim()}
                          className="btn btn-primary btn-sm"
                        >
                          {replyingTo === q.id ? (
                            <span className="animate-spin">⏳</span>
                          ) : (
                            <>
                              <Send size={14} />
                              {locale === 'fa' ? 'ارسال' : 'Send'}
                            </>
                          )}
                        </button>
                      </div>
                    </div>
                  ))}
                </div>
              </div>
            )}

            {/* Empty State when no results */}
            {filtered.length === 0 && filteredUserQuestions.length === 0 && (
              <div className="py-10">
                <EmptyState title={t('faq.noResults')} />
              </div>
            )}

            {/* Ask a Question Section */}
            <div className="mt-8 border-t border-gray-200 pt-8">
              {!showQuestionForm ? (
                <button
                  type="button"
                  onClick={() => setShowQuestionForm(true)}
                  className="flex w-full items-center justify-center gap-2 rounded-lg border-2 border-dashed border-gray-300 px-4 py-6 text-center transition hover:border-orange-400 hover:bg-orange-50"
                >
                  <HelpCircle size={20} className="text-gray-400" />
                  <span className="font-medium text-gray-600">
                    {locale === 'fa' ? 'سوالی دارید؟ بپرسید!' : 'Have a question? Ask us!'}
                  </span>
                </button>
              ) : (
                <div>
                  <h3 className="mb-4 text-lg font-semibold text-gray-900">
                    {locale === 'fa' ? 'سوال خود را بپرسید' : 'Ask Your Question'}
                  </h3>
                  {submitSuccess ? (
                    <div className="rounded-lg bg-green-50 p-4 text-green-700">
                      {locale === 'fa'
                        ? 'سوال شما با موفقیت ارسال شد. به زودی پاسخ داده خواهد شد.'
                        : 'Your question has been submitted successfully. We will answer it soon.'}
                    </div>
                  ) : (
                    <form onSubmit={handleSubmitQuestion} className="space-y-4">
                      <div>
                        <label className="mb-1 block text-sm font-medium text-gray-700">
                          {locale === 'fa' ? 'نام' : 'Name'}
                        </label>
                        <input
                          type="text"
                          required
                          value={questionForm.name}
                          onChange={(e) => setQuestionForm({ ...questionForm, name: e.target.value })}
                          className="input"
                          placeholder={locale === 'fa' ? 'نام کامل' : 'Full name'}
                        />
                      </div>
                      <div>
                        <label className="mb-1 block text-sm font-medium text-gray-700">
                          {locale === 'fa' ? 'دسته‌بندی' : 'Category'}
                        </label>
                        <select
                          required
                          value={questionForm.category}
                          onChange={(e) => setQuestionForm({ ...questionForm, category: e.target.value })}
                          className="input"
                        >
                          {categories.map((cat) => (
                            <option key={cat} value={cat}>
                              {t(`faq.${cat}` as TranslationKey) || cat}
                            </option>
                          ))}
                        </select>
                      </div>
                      <div>
                        <label className="mb-1 block text-sm font-medium text-gray-700">
                          {locale === 'fa' ? 'سوال شما' : 'Your Question'}
                        </label>
                        <textarea
                          required
                          rows={4}
                          value={questionForm.question}
                          onChange={(e) => setQuestionForm({ ...questionForm, question: e.target.value })}
                          className="input"
                          placeholder={locale === 'fa' ? 'سوال خود را بنویسید...' : 'Write your question...'}
                        />
                      </div>
                      <div className="flex gap-3">
                        <button
                          type="submit"
                          disabled={submitting}
                          className="btn btn-primary flex items-center gap-2"
                        >
                          {submitting ? (
                            <>
                              <span className="animate-spin">⏳</span>
                              {locale === 'fa' ? 'در حال ارسال...' : 'Sending...'}
                            </>
                          ) : (
                            <>
                              <Send size={16} />
                              {locale === 'fa' ? 'ارسال سوال' : 'Send Question'}
                            </>
                          )}
                        </button>
                        <button
                          type="button"
                          onClick={() => setShowQuestionForm(false)}
                          className="btn btn-outline"
                        >
                          {locale === 'fa' ? 'لغو' : 'Cancel'}
                        </button>
                      </div>
                    </form>
                  )}
                </div>
              )}
            </div>
          </div>
        </div>
      </section>

      <CtaBand />
    </>
  );
}
