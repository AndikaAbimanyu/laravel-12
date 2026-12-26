<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<table>
    @foreach($users as $key => $u)
        <tr>
            <td class="border border-slate-400 px-4 py-2 text-left">{{ $users->firstItem() + $key }}</td>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
        </tr>
    @endforeach
</table>
{!! $users->links() !!}