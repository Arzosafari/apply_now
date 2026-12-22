<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\LegalPage;

class LegalPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LegalPage::updateOrCreate(
            ['slug' => 'privacy-policy'],
            [
                'title_en' => 'Privacy Policy',
                'title_fa' => 'سیاست حفظ حریم خصوصی',
                'body_en' => "# Privacy Policy

This Privacy Policy describes how we collect, use, and protect your information.

## Information We Collect

We collect information you provide directly to us, such as when you fill out a consultation request form or contact us. This may include:
- Name and contact information
- Educational background
- Immigration status
- Documents you upload

## How We Use Your Information

We use your information to:
- Provide consultation services
- Process your applications
- Communicate with you about our services
- Improve our services

## Data Security

We implement appropriate security measures to protect your personal information. However, no method of transmission over the Internet is 100% secure.

## Your Rights

You have the right to:
- Access your personal information
- Correct inaccurate information
- Request deletion of your information

## Contact Us

If you have questions about this Privacy Policy, please contact us.",
                'body_fa' => "# سیاست حفظ حریم خصوصی

این سیاست حفظ حریم خصوصی نحوه جمع‌آوری، استفاده و محافظت از اطلاعات شما را توصیف می‌کند.

## اطلاعاتی که جمع‌آوری می‌کنیم

ما اطلاعاتی را که مستقیماً به ما ارائه می‌دهید جمع‌آوری می‌کنیم، مانند زمانی که فرم درخواست مشاوره را پر می‌کنید یا با ما تماس می‌گیرید. این ممکن است شامل موارد زیر باشد:
- نام و اطلاعات تماس
- پیشینه تحصیلی
- وضعیت مهاجرت
- اسنادی که آپلود می‌کنید

## نحوه استفاده از اطلاعات شما

ما از اطلاعات شما برای موارد زیر استفاده می‌کنیم:
- ارائه خدمات مشاوره
- پردازش درخواست‌های شما
- ارتباط با شما در مورد خدمات ما
- بهبود خدمات ما

## امنیت داده‌ها

ما اقدامات امنیتی مناسب را برای محافظت از اطلاعات شخصی شما اجرا می‌کنیم. با این حال، هیچ روش انتقال از طریق اینترنت 100٪ امن نیست.

## حقوق شما

شما حق دارید:
- به اطلاعات شخصی خود دسترسی پیدا کنید
- اطلاعات نادرست را اصلاح کنید
- درخواست حذف اطلاعات خود را بدهید

## تماس با ما

اگر سوالاتی در مورد این سیاست حفظ حریم خصوصی دارید، لطفاً با ما تماس بگیرید.",
            ]
        );

        LegalPage::updateOrCreate(
            ['slug' => 'terms-and-conditions'],
            [
                'title_en' => 'Terms and Conditions',
                'title_fa' => 'شرایط و ضوابط',
                'body_en' => "# Terms and Conditions

By using our services, you agree to these Terms and Conditions.

## Services

We provide immigration and study abroad consultation services. We do not guarantee visa approval or acceptance to educational institutions.

## Client Responsibilities

You agree to:
- Provide accurate and complete information
- Submit required documents on time
- Pay agreed fees for services
- Follow our professional advice

## Fees and Payments

All fees are non-refundable unless otherwise stated in writing. Payment schedules must be followed as agreed.

## Limitation of Liability

We are not responsible for:
- Visa rejection or delays
- Admission rejection by educational institutions
- Lost documents or delays in processing
- Consequences of providing false information

## Termination

We reserve the right to terminate services if:
- You provide false information
- You fail to make payments
- You engage in fraudulent activities

## Changes to Terms

We may update these terms at any time. Continued use of our services constitutes acceptance of updated terms.

## Contact

For questions about these terms, please contact us.",
                'body_fa' => "# شرایط و ضوابط

با استفاده از خدمات ما، شما با این شرایط و ضوابط موافقت می‌کنید.

## خدمات

ما خدمات مشاوره مهاجرت و تحصیل در خارج از کشور ارائه می‌دهیم. ما تضمین نمی‌کنیم که ویزا یا پذیرش در موسسات آموزشی به شما داده شود.

## مسئولیت‌های مشتری

شما موافقت می‌کنید که:
- اطلاعات دقیق و کامل ارائه دهید
- اسناد مورد نیاز را به موقع ارسال کنید
- هزینه‌های توافق شده برای خدمات را پرداخت کنید
- از توصیه‌های حرفه‌ای ما پیروی کنید

## هزینه‌ها و پرداخت‌ها

تمام هزینه‌ها غیرقابل استرداد هستند، مگر اینکه به صورت کتبی چیز دیگری ذکر شده باشد. برنامه‌های پرداخت باید طبق توافق دنبال شوند.

## محدودیت مسئولیت

ما مسئول موارد زیر نیستیم:
- رد یا تاخیر ویزا
- رد پذیرش توسط موسسات آموزشی
- گم شدن اسناد یا تاخیر در پردازش
- عواقب ارائه اطلاعات نادرست

## خاتمه

ما حق خاتمه خدمات را در موارد زیر داریم:
- شما اطلاعات نادرست ارائه دهید
- شما در پرداخت هزینه‌ها شکست بخورید
- شما در فعالیت‌های متقلبانه شرکت کنید

## تغییرات در شرایط

ما ممکن است این شرایط را در هر زمان به‌روز کنیم. ادامه استفاده از خدمات ما، پذیرش شرایط به‌روز شده را نشان می‌دهد.

## تماس

برای سوالات در مورد این شرایط، لطفاً با ما تماس بگیرید.",
            ]
        );
    }
}
