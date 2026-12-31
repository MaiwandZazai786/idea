<x-layout title="contact us">

    <h1 class="flex flex-col text-center font-bold text-4xl mt-3">Contact Us</h1>
    <div class="">

        <form action="{{ route('contact-us') }}" method="POST">
            @method('POST')
            @csrf
            <fieldset class="fieldset bg-base-200 border-base-200 rounded-box border p-4">
                <legend class="fieldset-legend">Contact Form</legend>

                <label class="floating-label">
                    <span>Full Name</span>
                    <input type="text" name="full_name" placeholder="Jhone Doe"
                        class="input input-primary w-full mb-2" />
                </label>

                <label class="floating-label">
                    <span>Your Email</span>
                    <input type="text" name="email" placeholder="mail@example.com"
                        class="input input-primary w-full mb-3" />
                </label>

                <label class="floating-label">
                    <textarea placeholder="Message" name="message" class="textarea md:textarea-md w-full textarea-primary min-h-32"></textarea>
                    <span>Message</span>
                </label>

                <button type="submit" class="btn btn-primary mt-2">Submit</button>
                <button class="btn btn-dash">Cancel</button>

            </fieldset>
        </form>
    </div>

</x-layout>
