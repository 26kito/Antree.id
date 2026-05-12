<x-app-layout>
    <div class="max-w-xl mx-auto py-10">
        <form method="POST" action="{{ route('business.store') }}" class="space-y-4">
            @csrf

            <div>
                <label>Business Name</label>
                <input type="text" name="name" class="w-full border rounded">
            </div>

            <div>
                <label>Address</label>
                <textarea name="address" class="w-full border rounded"></textarea>
            </div>

            <div>
                <label>Queue Prefix</label>
                <input type="text" name="queue_prefix" value="A" class="w-full border rounded">
            </div>

            <button class="bg-black text-white px-4 py-2 rounded">
                Create Business
            </button>
        </form>
    </div>
</x-app-layout>