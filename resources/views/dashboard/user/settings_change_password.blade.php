@extends('layouts.main')
<x-user-navbar :products="$products"/>

<div class="w-full min-h-screen bg-[#F1F5F9] pt-24 pb-16">
  <div class="max-w-xl mx-auto px-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Change Password</h1>

    @if (session('status'))
      <div class="mb-4 p-3 rounded-md bg-green-50 border border-green-200 text-green-800">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
      <div class="mb-4 p-3 rounded-md bg-red-50 border border-red-200 text-red-800">
        <ul class="list-disc pl-5 space-y-1">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('user.settings.password.update', ['id' => $user->id]) }}" class="bg-white rounded-lg shadow p-6 space-y-4" id="changePwdForm">
      @csrf

      <div>
        <label for="current_password" class="block text-sm font-medium text-gray-700">Current Password</label>
        <input id="current_password" name="current_password" type="password" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 py-2.5 px-3" />
        @error('current_password')
          <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="password" class="block text-sm font-medium text-gray-700">New Password</label>
        <input id="password" name="password" type="password" required minlength="8" pattern="(?=.*[a-z])(?=.*[A-Z]).{8,}" title="At least 8 characters, with at least one uppercase and one lowercase letter." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 py-2.5 px-3" />
        <p class="mt-1 text-xs text-gray-500">Must be at least 8 characters and include at least one uppercase and one lowercase letter.</p>
        @error('password')
          <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
        @error('password.regex')
          <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm New Password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" pattern="(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must match the new password format (8+ chars, one uppercase, one lowercase)." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 py-2.5 px-3" />
        <p id="confirmHelp" class="mt-1 text-sm text-red-600 hidden">Passwords do not match.</p>
      </div>

      <div class="flex items-center justify-between pt-2">
        <a href="{{ route('user.settings.show', ['id' => $user->id]) }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-md">Back</a>
        <button type="submit" id="submitBtn" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed text-white rounded-md font-medium">
          <svg id="btnSpinner" class="hidden h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
          </svg>
          <span id="btnText">Update Password</span>
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  (function() {
    const pwd = document.getElementById('password');
    const confirm = document.getElementById('password_confirmation');
    const submit = document.getElementById('submitBtn');
    const confirmHelp = document.getElementById('confirmHelp');
    const pattern = /^(?=.*[a-z])(?=.*[A-Z]).{8,}$/;
    const form = document.getElementById('changePwdForm');
    const currentInput = document.getElementById('current_password');
    const checkUrl = "{{ route('user.settings.password.check', ['id' => $user->id]) }}";
    const btnSpinner = document.getElementById('btnSpinner');
    const btnText = document.getElementById('btnText');

    function setProcessing(on) {
      if (on) {
        submit.disabled = true;
        btnSpinner.classList.remove('hidden');
        btnText.textContent = 'Processing...';
        // Disable inputs to avoid edits mid-flight
        currentInput.readOnly = true;
        pwd.readOnly = true;
        confirm.readOnly = true;
      } else {
        // Only re-enable if constraints are valid
        submit.disabled = !(pattern.test(pwd.value) && pwd.value === confirm.value);
        btnSpinner.classList.add('hidden');
        btnText.textContent = 'Update Password';
        currentInput.readOnly = false;
        pwd.readOnly = false;
        confirm.readOnly = false;
      }
    }

    // Toast element
    const toast = document.createElement('div');
    toast.className = 'fixed top-4 right-4 z-50 hidden';
    toast.innerHTML = `
      <div id="pwdToast" class="flex items-center gap-2 px-4 py-3 rounded-md bg-red-600 text-white shadow-lg">
        <svg xmlns=\"http://www.w3.org/2000/svg\" class=\"h-5 w-5\" viewBox=\"0 0 20 20\" fill=\"currentColor\"><path fill-rule=\"evenodd\" d=\"M10 18a8 8 0 100-16 8 8 0 000 16zM9 7a1 1 0 112 0v4a1 1 0 11-2 0V7zm1 8a1.5 1.5 0 110-3 1.5 1.5 0 010 3z\" clip-rule=\"evenodd\" /></svg>
        <span id=\"pwdToastMsg\">Current password is incorrect.</span>
      </div>`;
    document.body.appendChild(toast);

    function showToast(msg, type = 'error') {
      const wrap = document.getElementById('pwdToast');
      const text = document.getElementById('pwdToastMsg');
      if (wrap && text) {
        text.textContent = msg;
        // toggle colors
        if (type === 'success') {
          wrap.classList.remove('bg-red-600');
          wrap.classList.add('bg-green-600');
        } else {
          wrap.classList.remove('bg-green-600');
          wrap.classList.add('bg-red-600');
        }
        toast.classList.remove('hidden');
        setTimeout(() => { toast.classList.add('hidden'); }, 5000);
      }
    }

    function validate() {
      const okFormat = pattern.test(pwd.value);
      const okMatch = pwd.value.length > 0 && pwd.value === confirm.value;

      // Toggle border colors for UX
      pwd.classList.toggle('border-red-500', pwd.value.length > 0 && !okFormat);
      confirm.classList.toggle('border-red-500', confirm.value.length > 0 && !okMatch);

      // Show/hide confirm help
      if (confirm.value.length > 0 && !okMatch) {
        confirmHelp.classList.remove('hidden');
      } else {
        confirmHelp.classList.add('hidden');
      }

      // Enable submit when both conditions pass
      submit.disabled = !(okFormat && okMatch);
    }

    pwd.addEventListener('input', validate);
    confirm.addEventListener('input', validate);
    // Initial state
    validate();

    // On submit, verify current password via AJAX, then submit change via AJAX to stay on page
    form.addEventListener('submit', async function(e) {
      // If client format/match invalid, let normal validation handle
      if (submit.disabled) {
        e.preventDefault();
        return;
      }

      try {
        e.preventDefault(); // block submit until check passes
        setProcessing(true);
        const res = await fetch(checkUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify({ current_password: currentInput.value })
        });
        if (!res.ok) {
          showToast('Unable to verify current password. Please try again.');
          setProcessing(false);
          return;
        }
        const data = await res.json();
        if (!data.valid) {
          currentInput.classList.add('border-red-500');
          showToast('Current password is incorrect.');
          setProcessing(false);
          return; // stay on page
        }
        // Passed check: Now submit the password change via AJAX
        const updateUrl = "{{ route('user.settings.password.update', ['id' => $user->id]) }}";
        const res2 = await fetch(updateUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify({
            current_password: currentInput.value,
            password: pwd.value,
            password_confirmation: confirm.value
          })
        });
        if (res2.ok) {
          // Clear inputs and reset UI
          currentInput.value = '';
          pwd.value = '';
          confirm.value = '';
          confirmHelp.classList.add('hidden');
          showToast('Password changed successfully.', 'success');
          setProcessing(false);
          validate();
          return;
        }
        // Handle 422 validation
        if (res2.status === 422) {
          const j = await res2.json();
          let msg = j.message || 'Validation error';
          if (j.errors) {
            // Show first error message
            const first = Object.values(j.errors)[0];
            if (Array.isArray(first) && first.length > 0) msg = first[0];
          }
          showToast(msg);
        } else {
          showToast('Failed to update password. Please try again.');
        }
        setProcessing(false);
      } catch (err) {
        showToast('Network error. Please try again.');
        setProcessing(false);
      }
    });
  })();
</script>
