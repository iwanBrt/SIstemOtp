<x-guest-layout>
  <div class="space-y-8">
    <div>
      <h2 class="mt-6 text-center text-3xl font-bold tracking-tight text-gray-900">Verifikasi OTP</h2>
      <p class="mt-2 text-center text-sm text-gray-600">Kode OTP telah dikirim ke <span class="font-medium">{{ $email }}</span></p>
    </div>
    @if ($errors->any())
      <div class="rounded-md bg-red-50 p-4 text-sm text-red-700">
        <ul class="list-disc pl-5">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif
    @if (session('status'))
      <div class="rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('status') }}</div>
    @endif
    <form class="mt-8 space-y-6" method="POST" action="{{ route('otp.verify') }}">
      @csrf
      <input type="hidden" name="email" value="{{ $email }}" />
      <input type="hidden" name="redirect" value="{{ request('redirect') }}" />
      <div>
        <label for="otp" class="block text-sm font-medium text-gray-700">Kode OTP</label>
        <input id="otp" name="otp" type="text" inputmode="numeric" pattern="\d{6}" maxlength="6" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="______" />
      </div>
      <div class="flex items-center justify-between">
        <button type="submit" class="inline-flex justify-center rounded-md bg-indigo-600 py-2 px-4 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none">Verifikasi</button>
        <button form="resend" class="text-sm text-indigo-600 hover:text-indigo-500" type="submit">Kirim Ulang</button>
      </div>
    </form>
    <form id="resend" method="POST" action="{{ route('otp.resend') }}" class="hidden">
      @csrf
      <input type="hidden" name="email" value="{{ $email }}" />
    </form>
  </div>
  
</x-guest-layout>


