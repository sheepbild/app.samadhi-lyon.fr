@props(['discipline'])
{{--@if(auth()->check())
    <form method="POST"
          action="/{{ $discipline->categorie_id ? 'therapies' : 'yoga_classes'}}/{{ $discipline->id }}/reviews"
          class="mx-auto w-5/6">
        @csrf
        <div class="grid grid-cols-1 gap-x-10 gap-y-5 pt-10 sm:grid-cols-2">
            <div class="w-full">
                <label class="mb-2 block font-hk text-sm text-secondary"
                       for="name">{{ __('Name') }} *</label>
                <input
                    type="text"
                    placeholder="{{ __('Enter your name') }}"
                    value="{{ auth()->user()->name }}"
                    disabled
                    class="form-input bg-grey"
                    required
                    name="name"
                />
                <input
                    type="hidden"
                    name="discipline"
                    value="{{ $discipline->categorie_id  ? 'therapie' : 'yoga'}}"
                />
            </div>
            <div class="w-full pt-10 sm:pt-0">
                <label class="mb-2 block font-hk text-sm text-secondary">
                    {{ __('Rating') }} *
                </label>
                <div class="form-group">
                    <div class="col-sm-12">
                        <input required type="radio" id="star5" name="rating" value="1" /><label for="star1"></label>
                        <input required type="radio" id="star4" name="rating" value="2" /><label for="star2"></label>
                        <input required type="radio" id="star3" name="rating" value="3" /><label for="star3"></label>
                        <input required type="radio" id="star2" name="rating" value="4" /><label for="star4"></label>
                        <input required type="radio" id="star1" name="rating" value="5" /><label for="star5"></label>
                    </div>
                </div>
            </div>
        </div>
        <div class="sm:w-12/25 pt-10">
            <label
                for="message"
                class="mb-2 block font-hk text-sm text-secondary"
            >{{ __('Review Message') }} *</label
            >
            <textarea
                placeholder="{{ __('Write your review here') }}"
                class="form-textarea h-28"
                required
                name="message"
            ></textarea>
        </div>
        <button type="submit"  class="mt-10 btn btn-primary">{{ __('Submit Review') }}</button>
    </form>
@else
    <x-login-module-review></x-login-module-review>
@endif
--}}
