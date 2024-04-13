@props(['discipline'])
<div class="pb-16 sm:pb-20 md:pb-24" x-data="{ activeTab: 'description' }">
    <div class="tabs flex flex-col sm:flex-row" role="tablist">

        <span
            @click="activeTab = 'schedule'"
            class="tab-item cursor-pointer border-t-2 border-transparent bg-white px-10 py-5 text-center font-hk font-bold text-secondary transition-colors hover:bg-grey-light sm:text-left"
            :class="{ 'active': activeTab === 'schedule' }">
            {{ _('Schedule') }}
        </span>

        <span
            @click="activeTab = 'description'"
            class="tab-item cursor-pointer border-t-2 border-transparent bg-white px-10 py-5 text-center font-hk font-bold text-secondary transition-colors hover:bg-grey-light sm:text-left"
            :class="{ 'active': activeTab === 'description' }">
            Description
        </span>

        <span
            @click="activeTab = 'professionnel-information'"
            class="tab-item cursor-pointer border-t-2 border-transparent bg-white px-10 py-5 text-center font-hk font-bold text-secondary transition-colors hover:bg-grey-light sm:text-left"
            :class="{ 'active': activeTab === 'professionnel-information' }">
            {{ __('Professionnel Information') }}
        </span>

        <span
            @click="activeTab = 'reviews'"
            class="tab-item cursor-pointer border-t-2 border-transparent bg-white px-10 py-5 text-center font-hk font-bold text-secondary transition-colors hover:bg-grey-light sm:text-left"
            :class="{ 'active': activeTab === 'reviews' }">
            {{ __('Reviews') }}
        </span>

    </div>
    <div class="tab-content relative">
        <div
            :class="{ 'active': activeTab === 'schedule' }"
            class="tab-pane bg-grey-light py-10 transition-opacity md:py-16"
            role="tabpanel">

            <div class="mx-auto w-5/6 text-center sm:text-left">
                <x-frontend.disciplines.schedule :discipline="$discipline"></x-frontend.disciplines.schedule>
            </div>
        </div>
        <div
            :class="{ 'active': activeTab === 'description' }"
            class="tab-pane bg-grey-light py-10 transition-opacity md:py-16"
            role="tabpanel"
        >
            <div class="mx-auto w-5/6 text-center sm:text-left">
                <div class="font-hk text-base text-secondary">
                    @if($discipline->description)
                        {!! $discipline->description !!}
                    @else
                        Notre mission est d'offrir à nos clients une expérience holistique de bien-être en les guidant vers un équilibre mental,
                        physique et spirituel. Nous nous engageons à fournir des cours de yoga de haute qualité, adaptés à tous les niveaux,
                        ainsi que des thérapies naturelles qui favorisent la santé et la guérison. Notre objectif est d'inspirer nos clients à
                        adopter un mode de vie sain et équilibré, en leur offrant les outils et les ressources nécessaires pour cultiver leur
                        bien-être intérieur et extérieur
                    @endif
                </div>
            </div>
        </div>
        <div
            :class="{ 'active': activeTab === 'professionnel-information' }"
            class="tab-pane bg-grey-light py-10 transition-opacity md:py-16"
            role="tabpanel">

            <div class="mx-auto w-5/6 text-center sm:text-left">
                {{-- TODO Cristian : Both work ?? -> delete wrong file on server --}}
                {{--<x-frontend.disciplines.professionnel-information :prof="$discipline->prof"/>--}}
                <x-professionnel-information :prof="$discipline->prof"/>
            </div>
        </div>
        <div
            :class="{ 'active': activeTab === 'reviews' }"
            class="tab-pane bg-grey-light py-10 transition-opacity md:py-16"
            role="tabpanel">
            @foreach($discipline->reviews as $review)
                <x-frontend.disciplines.discipline-review :review="$review"/>
            @endforeach
            <x-review-form :discipline="$discipline"/>
        </div>
    </div>
</div>
