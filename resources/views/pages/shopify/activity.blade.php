@extends('layouts.app')
@section('topic')<span class="top_topic_text">Shopify Activity History</span>@endsection
@section('content')
<div class="card p-3"><h5>Synchronization activity</h5><div class="table-responsive"><table class="table table-sm"><thead style="background:#333;color:white"><tr><th>Date</th><th>Action</th><th>Description</th><th>User</th><th>Details</th></tr></thead><tbody>
@forelse($activity as $row)<tr><td>{{ $row->created_at }}</td><td>{{ $row->action }}</td><td>{{ $row->description }}</td><td>{{ $users[$row->user_id]??'Unknown' }}</td><td><details><summary>View</summary><pre>{{ json_encode(json_decode($row->details),JSON_PRETTY_PRINT) }}</pre></details></td></tr>
@empty<tr><td colspan="5">No synchronization activity yet.</td></tr>@endforelse
</tbody></table></div>{{ $activity->links() }}</div>
@endsection