<x-layout>
    <x-slot:title>
        Admin Inquiries page
    </x-slot:title>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Create At</th>
                <th>Update At</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($inquiries as $inquiry)
                <tr>
                    <td>{{ $inquiry->id }}</td>
                    <td>{{ $inquiry->name }}</td>
                    <td>{{ $inquiry->email }}</td>
                    <td>{{ $inquiry->message }}</td>
                    <td>{{ $inquiry->created_at }}</td>
                    <td>{{ $inquiry->updated_at }}</td>
                    <td>
                        <a href="{{ route("admin.inquiries.edit", ['id' => $inquiry->id]) }}" >Edit</a >
                        <form method = "POST" action="{{ route('admin.inquiries.destroy', ['id' => $inquiry]) }}">
                            @method('DELETE')  
                            <button type="submit">Delete</button>
                        </form>
                          
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-layout>