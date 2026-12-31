<x-layout title="contact us">

    <h1 class="flex flex-col text-center font-bold text-4xl mt-3">Contact Us</h1>
    <div class="">

        <fieldset class="fieldset bg-base-200 border-base-200 rounded-box border p-4">
            <legend class="fieldset-legend">Contact Form</legend>

            <label class="floating-label">
                <span>Full Name</span>
                <input type="text" placeholder="Jhone Doe" class="input input-primary w-full mb-2" />
            </label>

            <label class="floating-label">
                <span>Your Email</span>
                <input type="text" placeholder="mail@example.com" class="input input-primary w-full mb-3" />
            </label>

            <label class="floating-label">
                <textarea placeholder="Massege" class="textarea md:textarea-md w-full textarea-primary min-h-32"></textarea>
                <span>Massege</span>
            </label>

            <button class="btn btn-primary mt-2">Submit</button>
            <button class="btn btn-dash">Cancel</button>

        </fieldset>
    </div>

</x-layout>
