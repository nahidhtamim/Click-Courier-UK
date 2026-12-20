@extends('layouts.admin')

@section('title', 'Site Content')
@section('page-title', 'Site Content Settings')

@section('content')

    {{-- Tabs --}}
    <div class="mb-6 border-b border-slate-200 overflow-x-auto">
        <nav class="flex gap-1 -mb-px" id="settings-tabs">
            @foreach([
                'company' => 'Company Info',
                'social' => 'Social Media',
                'home' => 'Home Page',
                'about' => 'About Page',
                'contact' => 'Contact Page',
                'footer' => 'Footer',
                'terms' => 'Terms & Conditions',
                'privacy' => 'Privacy Policy',
                'integrations' => 'Integrations',
            ] as $tab => $label)
                <button type="button" data-tab="{{ $tab }}"
                        class="tab-btn px-5 py-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap {{ $loop->first ? 'border-emerald-500 text-emerald-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
                    {{ $label }}
                </button>
            @endforeach
        </nav>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Company Info --}}
        <div data-tab-content="company" class="tab-content">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
                <h3 class="font-bold text-slate-900 text-sm mb-4">Company Information</h3>

                {{-- Logo Upload --}}
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-2">Company Logo <span class="text-slate-400">(Optional)</span></label>
                    <div class="flex items-center gap-4">
                        @if(!empty($settings['company']['logo']))
                            <div class="relative group">
                                <img src="{{ asset('storage/' . $settings['company']['logo']) }}" alt="Logo" class="h-16 w-auto rounded-lg border border-slate-200 object-contain bg-slate-50 p-1">
                                <label class="absolute -top-2 -right-2 w-5 h-5 rounded-full bg-red-500 text-white flex items-center justify-center cursor-pointer hover:bg-red-600 transition-colors">
                                    <input type="checkbox" name="remove_logo" value="1" class="hidden" onchange="this.form.submit()">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </label>
                            </div>
                        @endif
                        <div>
                            <input type="file" name="logo" accept="image/png,image/jpeg,image/svg+xml,image/webp"
                                   class="text-sm text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-emerald-50 file:text-emerald-600 hover:file:bg-emerald-100 file:cursor-pointer">
                            <p class="text-[10px] text-slate-400 mt-1">PNG, JPG, SVG or WebP. Max 2MB.</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-2">Company Name</label>
                        <input type="text" name="settings[company][name]" value="{{ $settings['company']['name'] ?? '' }}"
                               class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-2">Email Address</label>
                        <input type="email" name="settings[company][email]" value="{{ $settings['company']['email'] ?? '' }}"
                               class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-2">Phone Number</label>
                        <input type="text" name="settings[company][phone]" value="{{ $settings['company']['phone'] ?? '' }}"
                               class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-2">Address / Location</label>
                        <input type="text" name="settings[company][address]" value="{{ $settings['company']['address'] ?? '' }}"
                               class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-2">Office Hours</label>
                        <input type="text" name="settings[company][office_hours]" value="{{ $settings['company']['office_hours'] ?? '' }}"
                               class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-2">Copyright Text</label>
                        <input type="text" name="settings[company][copyright]" value="{{ $settings['company']['copyright'] ?? '' }}"
                               class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                </div>
            </div>
        </div>

        {{-- Social Media --}}
        <div data-tab-content="social" class="tab-content hidden">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
                <h3 class="font-bold text-slate-900 text-sm mb-4">Social Media Links</h3>
                <p class="text-xs text-slate-400 mb-4">Leave empty to hide the icon from the website.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-2">Facebook URL</label>
                        <input type="url" name="settings[social][facebook_url]" value="{{ $settings['social']['facebook_url'] ?? '' }}"
                               placeholder="https://facebook.com/..."
                               class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-2">X (Twitter) URL</label>
                        <input type="url" name="settings[social][twitter_url]" value="{{ $settings['social']['twitter_url'] ?? '' }}"
                               placeholder="https://x.com/..."
                               class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-2">Instagram URL</label>
                        <input type="url" name="settings[social][instagram_url]" value="{{ $settings['social']['instagram_url'] ?? '' }}"
                               placeholder="https://instagram.com/..."
                               class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-2">LinkedIn URL</label>
                        <input type="url" name="settings[social][linkedin_url]" value="{{ $settings['social']['linkedin_url'] ?? '' }}"
                               placeholder="https://linkedin.com/..."
                               class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                </div>
            </div>
        </div>

        {{-- Home Page --}}
        <div data-tab-content="home" class="tab-content hidden">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
                <h3 class="font-bold text-slate-900 text-sm mb-4">Home Page - Hero Section</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-medium text-slate-500 mb-2">Hero Badge Text</label>
                        <input type="text" name="settings[home][hero_badge]" value="{{ $settings['home']['hero_badge'] ?? '' }}"
                               class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-2">Hero Title</label>
                        <input type="text" name="settings[home][hero_title]" value="{{ $settings['home']['hero_title'] ?? '' }}"
                               class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-2">Hero CTA Button Text</label>
                        <input type="text" name="settings[home][hero_cta_text]" value="{{ $settings['home']['hero_cta_text'] ?? '' }}"
                               class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-medium text-slate-500 mb-2">Hero Subtitle</label>
                        <textarea name="settings[home][hero_subtitle]" rows="2"
                                  class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">{{ $settings['home']['hero_subtitle'] ?? '' }}</textarea>
                    </div>
                </div>

                <h3 class="font-bold text-slate-900 text-sm pt-4 border-t border-slate-100">Hero Stats</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-5">
                    @for($i = 1; $i <= 3; $i++)
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-2">Stat {{ $i }} Value</label>
                        <input type="text" name="settings[home][stat_{{ $i }}_value]" value="{{ $settings['home']['stat_'.$i.'_value'] ?? '' }}"
                               class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        <label class="block text-xs font-medium text-slate-500 mb-2 mt-3">Stat {{ $i }} Label</label>
                        <input type="text" name="settings[home][stat_{{ $i }}_label]" value="{{ $settings['home']['stat_'.$i.'_label'] ?? '' }}"
                               class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                    @endfor
                </div>

                <h3 class="font-bold text-slate-900 text-sm pt-4 border-t border-slate-100">Mission & Vision (Home)</h3>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-2">Mission Text</label>
                    <textarea name="settings[home][mission_text]" rows="3"
                              class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">{{ $settings['home']['mission_text'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-2">Vision Text</label>
                    <textarea name="settings[home][vision_text]" rows="3"
                              class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">{{ $settings['home']['vision_text'] ?? '' }}</textarea>
                </div>

                <h3 class="font-bold text-slate-900 text-sm pt-4 border-t border-slate-100">CTA Section</h3>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-2">CTA Title</label>
                    <input type="text" name="settings[home][cta_title]" value="{{ $settings['home']['cta_title'] ?? '' }}"
                           class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-2">CTA Subtitle</label>
                    <textarea name="settings[home][cta_subtitle]" rows="2"
                              class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">{{ $settings['home']['cta_subtitle'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        {{-- About Page --}}
        <div data-tab-content="about" class="tab-content hidden">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
                <h3 class="font-bold text-slate-900 text-sm mb-4">About Page Content</h3>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-2">Hero Subtitle</label>
                    <textarea name="settings[about][hero_subtitle]" rows="2"
                              class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">{{ $settings['about']['hero_subtitle'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-2">Our Story - Paragraph 1</label>
                    <textarea name="settings[about][story_paragraph_1]" rows="6" class="richtext">{{ $settings['about']['story_paragraph_1'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-2">Our Story - Paragraph 2</label>
                    <textarea name="settings[about][story_paragraph_2]" rows="6" class="richtext">{{ $settings['about']['story_paragraph_2'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-2">Mission Text</label>
                    <textarea name="settings[about][mission_text]" rows="6" class="richtext">{{ $settings['about']['mission_text'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-2">Vision Text - Paragraph 1</label>
                    <textarea name="settings[about][vision_text]" rows="6" class="richtext">{{ $settings['about']['vision_text'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-2">Vision Text - Paragraph 2</label>
                    <textarea name="settings[about][vision_paragraph_2]" rows="6" class="richtext">{{ $settings['about']['vision_paragraph_2'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        {{-- Contact Page --}}
        <div data-tab-content="contact" class="tab-content hidden">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
                <h3 class="font-bold text-slate-900 text-sm mb-4">Contact Page Content</h3>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-2">Hero Subtitle</label>
                    <textarea name="settings[contact][hero_subtitle]" rows="2"
                              class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">{{ $settings['contact']['hero_subtitle'] ?? '' }}</textarea>
                </div>
                <p class="text-xs text-slate-400">Email, phone, address, and office hours are managed in the Company Info tab.</p>
            </div>
        </div>

        {{-- Footer --}}
        <div data-tab-content="footer" class="tab-content hidden">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
                <h3 class="font-bold text-slate-900 text-sm mb-4">Footer Content</h3>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-2">Footer Description</label>
                    <textarea name="settings[footer][description]" rows="3"
                              class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">{{ $settings['footer']['description'] ?? '' }}</textarea>
                </div>
                <p class="text-xs text-slate-400">Privacy Policy and Terms of Service links now point to their dedicated pages managed in the tabs above.</p>
            </div>
        </div>

        {{-- Terms & Conditions --}}
        <div data-tab-content="terms" class="tab-content hidden">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
                <h3 class="font-bold text-slate-900 text-sm mb-4">Terms & Conditions</h3>
                <p class="text-xs text-slate-400 mb-2">This content will be displayed on the <strong>/terms</strong> page. While it is empty, the page shows the standard text that comes with the website. Use the rich text editor to format your terms.</p>
                <div>
                    <textarea name="settings[legal][terms_content]" rows="20" class="richtext">{{ $settings['legal']['terms_content'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        {{-- Privacy Policy --}}
        <div data-tab-content="privacy" class="tab-content hidden">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
                <h3 class="font-bold text-slate-900 text-sm mb-4">Privacy Policy</h3>
                <p class="text-xs text-slate-400 mb-2">This content will be displayed on the <strong>/privacy</strong> page. While it is empty, the page shows the standard text that comes with the website. Use the rich text editor to format your privacy policy.</p>
                <div>
                    <textarea name="settings[legal][privacy_content]" rows="20" class="richtext">{{ $settings['legal']['privacy_content'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        {{-- Integrations --}}
        <div data-tab-content="integrations" class="tab-content hidden">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5">
                <h3 class="font-bold text-slate-900 text-sm mb-4">Tawk.to Live Chat</h3>
                <p class="text-xs text-slate-400 mb-2">Paste your Tawk.to widget embed script below. It will be injected into every public page. Leave empty to disable.</p>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-2">Tawk.to Script</label>
                    <textarea name="settings[integrations][tawkto_script]" rows="6" placeholder="<!--Start of Tawk.to Script-->&#10;<script>&#10;var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();&#10;...&#10;</script>&#10;<!--End of Tawk.to Script-->"
                              class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm font-mono focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">{{ $settings['integrations']['tawkto_script'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="px-6 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-bold rounded-lg transition-colors">
                Save All Settings
            </button>
        </div>
    </form>

@endsection

@push('scripts')
{{-- CKEditor 5 CDN (free, open source) --}}
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<style>
    .ck-editor__editable { min-height: 250px; font-family: Inter, sans-serif; font-size: 14px; }
    .ck-editor__editable:focus { border-color: #10b981 !important; box-shadow: 0 0 0 1px #10b981 !important; }
    .ck.ck-editor { border-radius: 0.5rem; overflow: hidden; border: 1px solid #e2e8f0; }
</style>
<script>
    // Tab switching
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.tab-btn').forEach(b => {
                b.classList.remove('border-emerald-500', 'text-emerald-600');
                b.classList.add('border-transparent', 'text-slate-500');
            });
            this.classList.remove('border-transparent', 'text-slate-500');
            this.classList.add('border-emerald-500', 'text-emerald-600');

            document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
            document.querySelector(`[data-tab-content="${this.dataset.tab}"]`).classList.remove('hidden');

            // Init CKEditor for newly visible textareas
            initEditors();
        });
    });

    function initEditors() {
        document.querySelectorAll('.richtext:not(.ck-initialized)').forEach(el => {
            if (el.closest('.tab-content.hidden')) return;
            el.classList.add('ck-initialized');
            ClassicEditor.create(el, {
                toolbar: ['heading', '|', 'bold', 'italic', 'underline', '|', 'bulletedList', 'numberedList', '|', 'link', '|', 'undo', 'redo', '|', 'removeFormat'],
                link: { addTargetToExternalLinks: true },
            }).catch(err => console.error(err));
        });
    }

    // Init CKEditor for visible textareas on load
    document.addEventListener('DOMContentLoaded', initEditors);
</script>
@endpush
