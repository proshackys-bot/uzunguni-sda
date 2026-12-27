@extends('admin.layout')

@section('title', 'Mipangilio - Admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <h2 class="text-2xl font-bold">Mipangilio ya Admin</h2>

    <!-- ============ BADILISHA PASSWORD ============ -->
    <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
        <h3 class="text-lg font-bold mb-1 text-amber-400">🔒 Badilisha Password</h3>
        <p class="text-sm text-slate-400 mb-4">Weka password ya sasa kisha password mpya.</p>

        @if($errors->any())
            <div class="mb-4 bg-red-900/40 border border-red-700 text-red-200 px-4 py-3 rounded-lg text-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.mipangilio.password') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Password ya Sasa</label>
                <input type="password" name="current_password" required
                       class="w-full p-3 bg-slate-900 border border-slate-700 rounded-lg text-white focus:outline-none focus:border-amber-500">
            </div>

            <div>
                <label class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Password Mpya</label>
                <input type="password" name="password" required minlength="6"
                       class="w-full p-3 bg-slate-900 border border-slate-700 rounded-lg text-white focus:outline-none focus:border-amber-500">
            </div>

            <div>
                <label class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Thibitisha Password Mpya</label>
                <input type="password" name="password_confirmation" required minlength="6"
                       class="w-full p-3 bg-slate-900 border border-slate-700 rounded-lg text-white focus:outline-none focus:border-amber-500">
            </div>

            <button type="submit" class="bg-amber-500 hover:bg-amber-400 text-slate-900 font-bold px-6 py-2.5 rounded-lg transition">
                Badilisha Password
            </button>
        </form>
    </div>

    <!-- ============ MIPANGILIO YA WEBSITE ============ -->
    <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
        <h3 class="text-lg font-bold mb-1 text-amber-400">⚙️ Mipangilio ya Website</h3>
        <p class="text-sm text-slate-400 mb-4">Taarifa hizi zinaweza kuonekana kwenye website.</p>

        <form action="{{ route('admin.mipangilio.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Jina la Kanisa</label>
                <input type="text" name="site_name" value="Uzunguni SDA Church"
                       class="w-full p-3 bg-slate-900 border border-slate-700 rounded-lg text-white">
            </div>

            <div>
                <label class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Namba ya WhatsApp</label>
                <input type="text" name="whatsapp_number" value="255628014326"
                       class="w-full p-3 bg-slate-900 border border-slate-700 rounded-lg text-white">
            </div>

            <div>
                <label class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Barua Pepe</label>
                <input type="email" name="email" value="info@uzunguni.com"
                       class="w-full p-3 bg-slate-900 border border-slate-700 rounded-lg text-white">
            </div>

            <button type="submit" class="bg-slate-600 hover:bg-slate-500 text-white font-bold px-6 py-2.5 rounded-lg transition">
                Hifadhi Mipangilio
            </button>
        </form>
    </div>
</div>
@endsection