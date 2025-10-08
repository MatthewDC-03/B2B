@extends('dashboard.admin.admin-main')
@section('admin-content')
<div class="overflow-x-auto w-full p-5">
    <div class="p-5 w-fit relative shadow-md sm:rounded-lg">
        <div class="pb-4 bg-white">
            <label for="table-search" class="sr-only">Search</label>
            <div class="relative mt-1">
                <div class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 20 20">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                    </svg>
                </div>
                <input type="text" id="table-search"
                    class="block pt-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-80 bg-gray-50 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Search for items">
            </div>
        </div>
  <!-- Import modal component -->
    @include('components.modal', [
        'id' => 'companyIdModal',
        'title' => 'User Approved',
        'slot' => '
            The Company ID for this user is:
            <span id="companyIdDisplay" class="font-bold text-indigo-600"></span>
        '
    ])
        <table class="w-full text-sm text-left rtl:text-right text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 ">
                <tr>
                    <th scope="col" class="px-6 py-3">ID</th>
                    <th scope="col" class="px-6 py-3">Name</th>
                    <th scope="col" class="px-6 py-3 whitespace-nowrap">Company Name</th>
                    <th scope="col" class="px-6 py-3">Email</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                    <th scope="col" class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                        {{$user->id}}
                    </th>
                    <td class="px-6 py-4">{{$user->name}}</td>
                    <td class="px-6 py-4">{{$user->companyname}}</td>
                    <td class="px-6 py-4">{{$user->email}}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($user->is_approved)
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Approved
                        </span>
                        @else
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            Not Approved
                        </span>
                        @endif
                    </td>
                   <td class="px-6 py-4">
                        <ul class="text-sm text-gray-700 flex justify-center items-center gap-2">
                            <li>
                                <button
                                    onclick="approveUser({{ $user->id }})"
                                    class="cursor-pointer rounded-lg px-4 py-2 text-green-800 bg-green-400 hover:bg-green-500 hover:text-green-900">
                                    Approve
                                </button>
                            </li>
                            <li>
                                <form action="{{ route('dashboard.admin.users.reject', $user->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="cursor-pointer rounded-lg px-4 py-2 text-red-800 bg-red-400 hover:bg-red-500 hover:text-red-900 whitespace-nowrap">
                                        Not Approved
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>


</div>

<script>
    // Approve user via AJAX (Updated to use new route)
    function approveUser(userId) {
        console.log("approveUser called with ID:", userId);

        fetch(`/dashboard/admin/users/${userId}/approve`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Network response was not ok");
            }
            return response.json();
        })
        .then(data => {
            console.log("Server response:", data);

            if (data.success) {
                // Show company ID inside modal
                document.getElementById('companyIdDisplay').textContent = data.companyId || data.company_Id;

                // Show modal
                const modal = document.getElementById('companyIdModal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            } else {
                alert(data.message || "Something went wrong");
            }
        })
        .catch(err => console.error("Fetch error:", err));
    }

    // Handle modal close
    document.addEventListener('click', function(e) {
        const modal = document.getElementById('companyIdModal');

        // Close if clicking close button
        if (e.target.id === 'closeModal') {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            location.reload(); // Optional reload
        }

        // Close if clicking outside modal content
        if (e.target.id === 'companyIdModal') {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    });
</script>
@endsection
