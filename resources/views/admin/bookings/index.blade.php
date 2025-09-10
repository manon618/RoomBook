@extends('layouts.app')
@section('content')
<div class="container">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h1 class="h4 mb-0">รายการจอง</h1>
    <span class="badge text-bg-secondary">คงเหลือ: {{ $inv->remaining }} ห้อง</span>
  </div>

  <div class="card">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>ชื่อ - นามสกุล</th>
              <th>ประเทศ</th>
              <th>คนเข้าพัก</th>
              <th>เบอร์/อีเมล</th>
              <th>ร่วมพัก</th>
              <th>วันที่</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($bookings as $b)
            <tr>
              <td>{{ $b->id }}</td>
              <td>{{ $b->first_name }} {{ $b->last_name }}</td>
              <td>{{ $b->country }}</td>
              <td>{{ $b->guest_count }}</td>
              <td>{{ $b->phone }}<br>{{ $b->email }}</td>
              <td>
                @foreach($b->guests as $g)
                  <div>- {{ $g->name }}</div>
                @endforeach
              </td>
              <td>{{ $b->created_at->format('Y-m-d H:i') }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
    <div class="card-footer">
      {{ $bookings->links() }}
    </div>
  </div>
</div>
@endsection
