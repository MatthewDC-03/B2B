@extends('dashboard.admin.admin-main')
@section('admin-content')
    <div class="overflow-x-auto w-full p-5" >
<div class="p-5 w-fit relative shadow-md sm:rounded-lg">
    <div class="pb-4 bg-white">
        <label for="table-search" class="sr-only">Search</label>
        <div class="relative mt-1">
            <div class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                </svg>
            </div>
            <input type="text" id="table-search" class="block pt-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-80 bg-gray-50 focus:ring-blue-500 focus:border-blue-500" placeholder="Search for items">
        </div>
    </div>
    <table class="w-full text-sm text-left rtl:text-right text-gray-500">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 ">
            <tr>
                <th scope="col" class="px-6 py-3">
                    ID
                </th>
                <th scope="col" class="px-6 py-3">
                    Name
                </th>
                <th scope="col" class="px-6 py-3 whitespace-nowrap">
                    Company Name
                </th>
                <th scope="col" class="px-6 py-3">
                    Email
                </th>
                <th scope="col" class="px-6 py-3">
                    Status
                </th>
                <th scope="col" class="px-6 py-3">
                    Actions
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">

                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                    {{$user->id}}
                </th>
                <td class="px-6 py-4">
                    {{$user->name}}
                </td>
                <td class="px-6 py-4">
                    {{$user->companyname}}
                </td>
                <td class="px-6 py-4">
                    {{$user->email}}
                </td>
                <td class="px-6 py-4 whitespace-nowrap" >
                    @if($user->is_approved)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 ">
                        Approved
                    </span>
                    @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                        Not Approved
                    </span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <ul class="text-sm text-gray-700 flex justify-center items-center gap-2">
                        <li>
                            <form action="{{ route('admin.user.approve', $user->id) }}" method="POST" class="inline">
                                @csrf
                                <button class="w-full cursor-pointer rounded-lg px-4 py-2 text-green-800 bg-green-400 hover:bg-green-500 hover:text-green-900 text-left" type="submit">Approve</button>
                            </form>
                        </li>
                        <li>
                            <form action="{{ route('admin.user.disapprove', $user->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-full cursor-pointer rounded-lg px-4 py-2 text-red-800 bg-red-400 hover:bg-red-500 hover:text-red-900 text-left whitespace-nowrap">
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
        <x-modal/>


    <script>
        function approveUser(userId) {
            fetch(`/dashboard/admin/user/${userId}/approve`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show modal with company ID
                    document.getElementById('companyIdDisplay').textContent = data.companyId;
                    document.getElementById('companyIdModal').classList.remove('hidden');

                    // Refresh the table or update UI as needed
                    location.reload();
                }
            });
        }

        // Modal close button
        document.getElementById('closeModal').addEventListener('click', function() {
            document.getElementById('companyIdModal').classList.add('hidden');
        });
    </script>
@endsection



{{-- <table class="table-auto w-full">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Approved</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->is_approved  ? 'Approved' : 'Not Approved' }}</td>
                <td>
                    <form action="{{ route('admin.user.approve', $user->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-green-500 text-white px-2 py-1 rounded">Approve</button>
                    </form>
                    <form action="{{ route('admin.user.disapprove', $user->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded">Not Approved</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
 --}}

