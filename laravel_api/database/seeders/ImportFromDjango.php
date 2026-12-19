<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Service;
use App\Models\Destination;
use App\Models\Expert;
use App\Models\Testimonial;
use App\Models\VideoTestimonial;
use App\Models\Consultation;
use App\Models\ContactMessage;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ImportFromDjango extends Seeder
{
    public function run(): void
    {
        $this->command->info('Importing data from Django database...');

        try {
            // Import admins
            $this->command->info('Importing admins...');
            $djangoAdmins = DB::connection('django')->table('admins')->get();
            foreach ($djangoAdmins as $admin) {
                Admin::updateOrCreate(
                    ['email' => $admin->email],
                    [
                        'password' => $admin->password, // Django hashes are different, may need reset
                        'first_name' => $admin->first_name ?? '',
                        'last_name' => $admin->last_name ?? '',
                        'role' => $admin->role ?? 'owner',
                        'is_active' => isset($admin->is_active) ? $admin->is_active : true,
                        'last_login_at' => $admin->last_login_at ?? null,
                        'email_verified_at' => null, // Reset for Django imports
                    ]
                );
            }

            // Import services
            $this->command->info('Importing services...');
            $djangoServices = DB::connection('django')->table('services')->get();
            foreach ($djangoServices as $service) {
                Service::updateOrCreate(
                    ['id' => $service->id],
                    [
                        'slug' => $service->slug ?? '',
                        'category_en' => $service->category_en ?? 'Immigration',
                        'category_fa' => $service->category_fa ?? 'مهاجرت',
                        'icon' => $service->icon ?? 'globe',
                        'image' => $service->image ?? '',
                        'title_en' => $service->title_en ?? '',
                        'title_fa' => $service->title_fa ?? '',
                        'short_en' => $service->short_en ?? '',
                        'short_fa' => $service->short_fa ?? '',
                        'description_en' => $service->description_en ?? '',
                        'description_fa' => $service->description_fa ?? '',
                        'eligibility_en' => $service->eligibility_en ?? '[]',
                        'eligibility_fa' => $service->eligibility_fa ?? '[]',
                        'documents_en' => $service->documents_en ?? '[]',
                        'documents_fa' => $service->documents_fa ?? '[]',
                        'process_en' => $service->process_en ?? '[]',
                        'process_fa' => $service->process_fa ?? '[]',
                        'benefits_en' => $service->benefits_en ?? '[]',
                        'benefits_fa' => $service->benefits_fa ?? '[]',
                        'faqs_en' => $service->faqs_en ?? '[]',
                        'faqs_fa' => $service->faqs_fa ?? '[]',
                        'timeline_en' => $service->timeline_en ?? null,
                        'timeline_fa' => $service->timeline_fa ?? null,
                        'seo_title_en' => $service->seo_title_en ?? null,
                        'seo_title_fa' => $service->seo_title_fa ?? null,
                        'seo_description_en' => $service->seo_description_en ?? null,
                        'seo_description_fa' => $service->seo_description_fa ?? null,
                        'featured' => isset($service->featured) ? $service->featured : false,
                        'published' => isset($service->published) ? $service->published : true,
                        'sort_order' => $service->sort_order ?? 0,
                    ]
                );
            }

            // Import destinations
            $this->command->info('Importing destinations...');
            $djangoDestinations = DB::connection('django')->table('destinations')->get();
            foreach ($djangoDestinations as $dest) {
                Destination::updateOrCreate(
                    ['id' => $dest->id],
                    [
                        'slug' => $dest->slug ?? '',
                        'country_code' => $dest->country_code ?? '',
                        'flag' => $dest->flag ?? '',
                        'image' => $dest->image ?? '',
                        'name_en' => $dest->name_en ?? '',
                        'name_fa' => $dest->name_fa ?? '',
                        'tagline_en' => $dest->tagline_en ?? '',
                        'tagline_fa' => $dest->tagline_fa ?? '',
                        'overview_en' => $dest->overview_en ?? '',
                        'overview_fa' => $dest->overview_fa ?? '',
                        'education_en' => $dest->education_en ?? '',
                        'education_fa' => $dest->education_fa ?? '',
                        'universities_en' => $dest->universities_en ?? '[]',
                        'universities_fa' => $dest->universities_fa ?? '[]',
                        'study_pathways_en' => $dest->study_pathways_en ?? '[]',
                        'study_pathways_fa' => $dest->study_pathways_fa ?? '[]',
                        'work_pathways_en' => $dest->work_pathways_en ?? '[]',
                        'work_pathways_fa' => $dest->work_pathways_fa ?? '[]',
                        'pr_pathways_en' => $dest->pr_pathways_en ?? '[]',
                        'pr_pathways_fa' => $dest->pr_pathways_fa ?? '[]',
                        'family_pathways_en' => $dest->family_pathways_en ?? '[]',
                        'family_pathways_fa' => $dest->family_pathways_fa ?? '[]',
                        'investment_pathways_en' => $dest->investment_pathways_en ?? '[]',
                        'investment_pathways_fa' => $dest->investment_pathways_fa ?? '[]',
                        'highlights_en' => $dest->highlights_en ?? '[]',
                        'highlights_fa' => $dest->highlights_fa ?? '[]',
                        'eligibility_en' => $dest->eligibility_en ?? '[]',
                        'eligibility_fa' => $dest->eligibility_fa ?? '[]',
                        'documents_en' => $dest->documents_en ?? '[]',
                        'documents_fa' => $dest->documents_fa ?? '[]',
                        'process_en' => $dest->process_en ?? '[]',
                        'process_fa' => $dest->process_fa ?? '[]',
                        'seo_title_en' => $dest->seo_title_en ?? null,
                        'seo_title_fa' => $dest->seo_title_fa ?? null,
                        'seo_description_en' => $dest->seo_description_en ?? null,
                        'seo_description_fa' => $dest->seo_description_fa ?? null,
                        'featured' => isset($dest->featured) ? $dest->featured : false,
                        'published' => isset($dest->published) ? $dest->published : true,
                        'sort_order' => $dest->sort_order ?? 0,
                    ]
                );
            }

            // Import experts
            $this->command->info('Importing experts...');
            $djangoExperts = DB::connection('django')->table('experts')->get();
            foreach ($djangoExperts as $expert) {
                Expert::updateOrCreate(
                    ['id' => $expert->id],
                    [
                        'name' => $expert->name,
                        'title' => $expert->title ?? '',
                        'bio' => $expert->bio ?? '',
                        'image' => $expert->image ?? '',
                        'featured' => isset($expert->featured) ? $expert->featured : false,
                        'published' => isset($expert->published) ? $expert->published : true,
                    ]
                );
            }

            // Import testimonials
            $this->command->info('Importing testimonials...');
            $djangoTestimonials = DB::connection('django')->table('testimonials')->get();
            foreach ($djangoTestimonials as $testimonial) {
                Testimonial::updateOrCreate(
                    ['id' => $testimonial->id],
                    [
                        'name' => $testimonial->name,
                        'content' => $testimonial->content ?? '',
                        'role' => $testimonial->role ?? '',
                        'image' => $testimonial->image ?? '',
                        'rating' => isset($testimonial->rating) ? $testimonial->rating : 5,
                        'featured' => isset($testimonial->featured) ? $testimonial->featured : false,
                        'published' => isset($testimonial->published) ? $testimonial->published : true,
                    ]
                );
            }

            // Import video testimonials
            $this->command->info('Importing video testimonials...');
            $djangoVideoTestimonials = DB::connection('django')->table('video_testimonials')->get();
            foreach ($djangoVideoTestimonials as $vt) {
                VideoTestimonial::updateOrCreate(
                    ['id' => $vt->id],
                    [
                        'name' => $vt->name,
                        'video_url' => $vt->video_url ?? '',
                        'thumbnail' => $vt->thumbnail ?? '',
                        'featured' => isset($vt->featured) ? $vt->featured : false,
                        'published' => isset($vt->published) ? $vt->published : true,
                    ]
                );
            }

            // Import consultations
            $this->command->info('Importing consultations...');
            $djangoConsultations = DB::connection('django')->table('consultations')->get();
            foreach ($djangoConsultations as $consultation) {
                Consultation::updateOrCreate(
                    ['id' => $consultation->id],
                    [
                        'name' => $consultation->name,
                        'email' => $consultation->email,
                        'phone' => $consultation->phone ?? '',
                        'service' => $consultation->service ?? '',
                        'destination' => $consultation->destination ?? '',
                        'message' => $consultation->message ?? '',
                        'status' => $consultation->status ?? 'pending',
                    ]
                );
            }

            // Import contact messages
            $this->command->info('Importing contact messages...');
            $djangoMessages = DB::connection('django')->table('contact_messages')->get();
            foreach ($djangoMessages as $message) {
                ContactMessage::updateOrCreate(
                    ['id' => $message->id],
                    [
                        'name' => $message->name,
                        'email' => $message->email,
                        'subject' => $message->subject ?? '',
                        'message' => $message->message ?? '',
                        'read' => isset($message->read) ? $message->read : false,
                    ]
                );
            }

            // Import study programs (may be large, do in chunks)
            $this->command->info('Importing study programs...');
            $djangoPrograms = DB::connection('django')->table('study_programs')->get();
            foreach ($djangoPrograms as $program) {
                StudyProgram::updateOrCreate(
                    ['id' => $program->id],
                    [
                        'external_id' => $program->external_id ?? null,
                        'slug' => $program->slug ?? '',
                        'country' => $program->country ?? '',
                        'data_source' => $program->data_source ?? '',
                        'course_name' => $program->course_name ?? '',
                        'course_name_short' => $program->course_name_short ?? '',
                        'academy' => $program->academy ?? '',
                        'city' => $program->city ?? '',
                        'languages' => $program->languages ?? '',
                        'language_level_german' => $program->language_level_german ?? '',
                        'language_level_english' => $program->language_level_english ?? '',
                        'subject' => $program->subject ?? '',
                        'tuition_fees' => $program->tuition_fees ?? '',
                        'programme_duration' => $program->programme_duration ?? '',
                        'beginning' => $program->beginning ?? '',
                        'application_deadline' => $program->application_deadline ?? '',
                        'cost_string' => $program->cost_string ?? '',
                        'course_type' => $program->course_type ?? '',
                        'is_elearning' => isset($program->is_elearning) ? $program->is_elearning : false,
                        'is_complete_online_possible' => isset($program->is_complete_online_possible) ? $program->is_complete_online_possible : false,
                        'financial_support' => $program->financial_support ?? '',
                        'structured_research' => $program->structured_research ?? '',
                        'support_international_students' => $program->support_international_students ?? '',
                        'link' => $program->link ?? '',
                        'image' => $program->image ?? '',
                        'request_language' => $program->request_language ?? '',
                        'description' => $program->description ?? '',
                        'admission_requirements' => $program->admission_requirements ?? '',
                        'language_requirements' => $program->language_requirements ?? '',
                        'application_documents' => $program->application_documents ?? '',
                        'living_costs' => $program->living_costs ?? '',
                        'scholarship_info' => $program->scholarship_info ?? '',
                        'contact_info' => $program->contact_info ?? '',
                        'published' => isset($program->published) ? $program->published : true,
                        'featured' => isset($program->featured) ? $program->featured : false,
                    ]
                );
            }

            $this->command->info('Data import completed!');
        } catch (\Exception $e) {
            $this->command->error('Import failed: ' . $e->getMessage());
        }
    }
}
