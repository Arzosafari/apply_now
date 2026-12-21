import { useState, useEffect } from 'react';
import { Video } from 'lucide-react';
import { useLocale } from '@/lib/i18n';
import { PageHero } from '@/components/PageHero';
import { LoadingScreen } from '@/components/LoadingScreen';
import { publicApi } from '@/lib/api';

interface VideoTestimonial {
  id: number;
  name: string;
  country: string;
  video_url?: string;
  video_file?: string;
  thumbnail?: string;
  published: boolean;
  created_at: string;
}

export function VideoTestimonialsPage() {
  const { t, locale } = useLocale();
  const [testimonials, setTestimonials] = useState<VideoTestimonial[]>([]);
  const [loading, setLoading] = useState(true);

  // Fetch video testimonials
  useEffect(() => {
    const loadTestimonials = async () => {
      try {
        const res = await publicApi.videoTestimonials();
        setTestimonials(res.items || []);
      } catch (err) {
        console.error('Failed to load video testimonials:', err);
      } finally {
        setLoading(false);
      }
    };
    loadTestimonials();
  }, []);

  if (loading) return <LoadingScreen />;

  const publishedTestimonials = testimonials.filter(t => t.published);

  return (
    <div className="min-h-screen bg-gray-50">
      <PageHero
        title={locale === 'fa' ? 'همراهان ما' : 'Our Testimonials'}
        subtitle={locale === 'fa' ? 'تجربیات دانشجویان موفق را ببینید' : 'See experiences of successful students'}
        bgImage="/images/hero-city.jpg"
      />

      <div className="shell py-12">
        <h2 className="mb-8 text-2xl font-bold text-navy">
          {locale === 'fa' ? 'ویدیوهای همکاران' : 'Partner Videos'}
        </h2>

        {publishedTestimonials.length === 0 ? (
          <div className="rounded-xl bg-white p-12 text-center shadow-sm">
            <Video size={48} className="mx-auto mb-4 text-gray-400" />
            <p className="text-lg text-gray-600">
              {locale === 'fa' ? 'هنوز ویدیویی منتشر نشده است' : 'No videos published yet'}
            </p>
          </div>
        ) : (
          <div className="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            {publishedTestimonials.map((testimonial) => (
              <div key={testimonial.id} className="overflow-hidden rounded-xl bg-white shadow-sm">
                <div className="relative aspect-video bg-gray-900">
                  {testimonial.thumbnail ? (
                    <img
                      src={testimonial.thumbnail}
                      alt={testimonial.name}
                      className="h-full w-full object-cover"
                    />
                  ) : (
                    <div className="flex h-full items-center justify-center">
                      <Video size={48} className="text-gray-600" />
                    </div>
                  )}
                  <video
                    src={testimonial.video_file || testimonial.video_url}
                    controls
                    className="absolute inset-0 h-full w-full"
                  />
                </div>
                <div className="p-4">
                  <h3 className="font-semibold text-navy">{testimonial.name}</h3>
                  {testimonial.country && (
                    <p className="text-sm text-gray-600">{testimonial.country}</p>
                  )}
                </div>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  );
}
