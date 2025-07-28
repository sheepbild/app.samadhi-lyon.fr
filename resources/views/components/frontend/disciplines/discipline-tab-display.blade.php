@props(['discipline', 'events', 'nextDate', 'discipline_type'])

@push('scripts')
    <script>
        $(document).ready(function() {
            $('.anchor_button').on('click', function() {
                $('html, body').animate({
                    scrollTop: $('#tabs-more').offset().top
                }, 1000); // 1000 milliseconds = 1 second
            });
        });
    </script>
@endpush

<div class="pb-16 sm:pb-20 md:pb-24" id="tabs-more">
    <div class="tabs flex flex-col sm:flex-row" role="tablist">
        @if((get_class($discipline) == 'App\Models\Therapie' && optional($discipline->prof)->has_therapist_subscription) || get_class($discipline) != 'App\Models\Therapie')
            <span
                @click="activeTab = 'schedule'"
                class="tab-item cursor-pointer border-t-2 border-transparent bg-white px-10 py-5 text-center font-hk font-bold text-secondary transition-colors hover:bg-grey-light sm:text-left"
                :class="{ 'active': activeTab === 'schedule' }">
                {{ __('Schedule') }}
            </span>
        @endif
        <span
            @click="activeTab = 'professionnel-information'"
            class="tab-item cursor-pointer border-t-2 border-transparent bg-white px-10 py-5 text-center font-hk font-bold text-secondary transition-colors hover:bg-grey-light sm:text-left"
            :class="{ 'active': activeTab === 'professionnel-information' }">
            {{ __('Professionnel Information') }}
        </span>
        @if($discipline->reviews->count() > 0)
            <span
                @click="activeTab = 'reviews'"
                class="tab-item cursor-pointer border-t-2 border-transparent bg-white px-10 py-5 text-center font-hk font-bold text-secondary transition-colors hover:bg-grey-light sm:text-left"
                :class="{ 'active': activeTab === 'reviews' }">
                {{ __('Reviews') }} ({{ $discipline->reviews->count() }})
            </span>
        @endif
    </div>
    <div class="tab-content relative">
        @if((get_class($discipline) == 'App\Models\Therapie' && optional($discipline->prof)->has_therapist_subscription) || get_class($discipline) != 'App\Models\Therapie')
            <div
                :class="{ 'active': activeTab === 'schedule' }"
                class="tab-pane bg-grey-light py-10 transition-opacity md:py-16"
                role="tabpanel">

                <div class="mx-auto md-w-5/6 w-full text-center sm:text-left">
                    <x-frontend.disciplines.schedule :discipline="$discipline" :events="$events" :nextDate="$nextDate" :discipline_type="$discipline_type"></x-frontend.disciplines.schedule>
                </div>
            </div>
        @endif
        <div
            :class="{ 'active': activeTab === 'professionnel-information' }"
            class="tab-pane bg-grey-light py-10 transition-opacity md:py-16"
            role="tabpanel">

            <div class="mx-auto w-5/6 text-center sm:text-left">
                <x-frontend.disciplines.professionnel-information :prof="$discipline->prof"/>
            </div>
        </div>
        <div
            :class="{ 'active': activeTab === 'reviews' }"
            class="tab-pane bg-grey-light py-10 transition-opacity md:py-16"
            role="tabpanel">
            @if($discipline->reviews->count())
                @foreach($discipline->reviews as $review)
                    <x-frontend.disciplines.discipline-review :review="$review"/>
                @endforeach
            @else
                <p class="ml-8">
                    Aucun avis sur cette discipline.
                </p>
            @endif
            <x-frontend.disciplines.review-form :discipline="$discipline"/>
        </div>
    </div>
</div>
<script>
    @if(request()->get('selected_tab'))
        $('html, body').animate({
            scrollTop: $("#tabs-more").offset().top
        }, 1000);
    @endif
</script>
