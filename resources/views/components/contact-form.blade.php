@props(['services'])
@php $bag = $errors->getBag('contact'); @endphp
<form id="contactForm" class="contact-form" method="POST" action="{{ route('contact.store') }}">
    @csrf
    @if (session('contact_sent'))
        <p class="form-success" role="status">Thank you! Your message was sent. We will contact you soon.</p>
    @endif

    <div class="hp" aria-hidden="true">
        <label for="website">Website</label>
        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
    </div>

    @foreach ([['name', 'Full Name', 'text', 'name'], ['email', 'Email Address', 'email', 'email'], ['phone', 'Phone Number', 'tel', 'tel']] as [$field, $label, $type, $autocomplete])
        <div class="form-group">
            <label for="{{ $field }}">{{ $label }}</label>
            <input type="{{ $type }}" id="{{ $field }}" name="{{ $field }}" value="{{ old($field) }}" autocomplete="{{ $autocomplete }}" required>
            @if ($bag->has($field)) <p class="field-error">{{ $bag->first($field) }}</p> @endif
        </div>
    @endforeach

    <div class="form-group">
        <label for="service">Service of Interest</label>
        <select id="service" name="service" required>
            <option value="">Choose a service</option>
            @foreach ([...$services, \App\Http\Requests\ContactRequest::OTHER] as $option)
                <option @selected(old('service') === $option)>{{ $option }}</option>
            @endforeach
        </select>
        @if ($bag->has('service')) <p class="field-error">{{ $bag->first('service') }}</p> @endif
    </div>

    <div class="form-group">
        <label for="message">Tell us about your project</label>
        <textarea id="message" name="message" rows="4" maxlength="5000" required>{{ old('message') }}</textarea>
        @if ($bag->has('message')) <p class="field-error">{{ $bag->first('message') }}</p> @endif
    </div>

    <button type="submit" class="btn btn-primary btn-block">Send Message</button>
</form>
