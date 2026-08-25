<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NIS Portal - Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        nis: {
                            green: '#008753',
                            red: '#E3001B'
                        }
                    }
                }
            }
        }
    </script>
</head>

<body
    class="font-sans text-gray-900 antialiased bg-gray-50 flex flex-col min-h-screen items-center justify-center pt-6 sm:pt-0">

    <!-- LOGO -->
    <div class="mb-6 text-center">
        <div class="bg-white p-3 rounded-full shadow-sm inline-block">
            <img src="{{ asset('images/nis-logo.png') }}" alt="NIS Logo" class="h-16 w-auto">
        </div>
        <h1 class="mt-4 text-2xl font-bold text-nis-green uppercase tracking-wide">Nigeria Immigration Service</h1>
        <p class="text-sm text-gray-500 font-bold tracking-widest uppercase">Secure Portal Registration</p>
    </div>

    <!-- FORM CARD -->
    <div
        class="w-full sm:max-w-lg mt-2 px-8 py-8 bg-white shadow-xl overflow-hidden sm:rounded-lg border-t-4 border-nis-green">

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <!-- Name -->
            <div>
                <label class="block font-bold text-xs text-gray-700 uppercase tracking-widest mb-1">Full Name</label>
                <input type="text" name="name"
                    class="block w-full h-10 border-gray-300 focus:border-nis-green focus:ring-nis-green rounded-md shadow-sm text-sm"
                    value="{{ old('name') }}" required autofocus>
                @error('name')
                    <span class="text-red-600 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <!-- Service ID & Phone -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-xs text-gray-700 uppercase tracking-widest mb-1">Service
                        ID</label>
                    <input type="text" name="service_number"
                        class="block w-full h-10 border-gray-300 focus:border-nis-green focus:ring-nis-green rounded-md shadow-sm text-sm"
                        value="{{ old('service_number') }}" required>
                    @error('service_number')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block font-bold text-xs text-gray-700 uppercase tracking-widest mb-1">Phone</label>
                    <input type="text" name="phone"
                        class="block w-full h-10 border-gray-300 focus:border-nis-green focus:ring-nis-green rounded-md shadow-sm text-sm"
                        value="{{ old('phone') }}" required>
                    @error('phone')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Email -->
            <div>
                <label class="block font-bold text-xs text-gray-700 uppercase tracking-widest mb-1">Official
                    Email</label>
                <input type="email" name="email"
                    class="block w-full h-10 border-gray-300 focus:border-nis-green focus:ring-nis-green rounded-md shadow-sm text-sm"
                    value="{{ old('email') }}" required>
                @error('email')
                    <span class="text-red-600 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <!-- Group Selection -->
            <div>
                <label class="block font-bold text-xs text-gray-700 uppercase tracking-widest mb-1">Rank / Unit
                    Group</label>
                <select name="group_id"
                    class="block w-full h-10 border-gray-300 focus:border-nis-green focus:ring-nis-green rounded-md shadow-sm text-sm bg-white"
                    required>
                    <option value="" disabled selected>Select Group</option>
                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}">{{ $group->name }}</option>
                    @endforeach
                </select>
                @error('group_id')
                    <span class="text-red-600 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-3 mt-4">
                <p class="text-xs text-yellow-800">
                    <strong>Note:</strong> A secure system-generated passcode will be displayed to you immediately after
                    registration.
                </p>
            </div>

            <div class="flex items-center justify-between mt-6">
                <a class="text-xs text-gray-600 hover:text-nis-green underline" href="{{ route('login') }}">
                    Already registered?
                </a>

                <button type="submit"
                    class="bg-nis-green hover:bg-green-700 text-white font-bold py-2 px-6 rounded-md shadow-lg text-xs uppercase tracking-widest transition">
                    Register
                </button>
            </div>
        </form>
    </div>
</body>

</html>
