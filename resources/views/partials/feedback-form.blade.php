    @php $feedbackErrors = $errors->hasBag('feedback'); @endphp
    <section class="feedback" id="feedback">
        <div class="container feedback-box">
            <div class="feedback-image-box">
                <img src="{{ asset('img/jpg/feedbackForm.jpg') }}" alt="feedbackForm">
            </div>
            <div class="feedback-form-box">
                <h3>Обнаружили ошибку или хотите что-то предложить?</h3>
                <form method="POST" action="{{ route('feedback.store') }}">
                    @csrf
                    <input type="text" name="name" placeholder="Введите ваше имя" value="{{ auth()->check() ? auth()->user()->name : ($feedbackErrors ? old('name') : '') }}"@auth readonly @endauth>
                    @error('name', 'feedback')<div class="field-error">{{ $message }}</div>@enderror
                    <input type="email" name="email" placeholder="Введите вашу почту" value="{{ auth()->check() ? auth()->user()->email : ($feedbackErrors ? old('email') : '') }}"@auth readonly @endauth>
                    @error('email', 'feedback')<div class="field-error">{{ $message }}</div>@enderror
                    <input type="text" name="subject" placeholder="Тема обращения" value="{{ $feedbackErrors ? old('subject') : '' }}">
                    @error('subject', 'feedback')<div class="field-error">{{ $message }}</div>@enderror
                    <textarea name="message" placeholder="Описание проблемы">{{ $feedbackErrors ? old('message') : '' }}</textarea>
                    @error('message', 'feedback')<div class="field-error">{{ $message }}</div>@enderror
                    <button type="submit">Представить на рассмотрение</button>
                </form>
            </div>
        </div>
    </section>
