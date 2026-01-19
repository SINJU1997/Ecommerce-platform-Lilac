<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Waggy - Admin Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container-fluid d-flex justify-content-between align-items-center pt-3">
        <h1>
            <a href="/admin/dashboard" class="text-decoration-none">Welcome {{ Auth::user()->name }}</a>
        </h1>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.orders') }}" class="btn btn-dark mt-3">View All Orders</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-danger mt-3" type="submit">Logout</button>
            </form>
        </div>
    </div>


    <hr>

    <div class="container mt-4">
        <h2>All Orders</h2>

        <table class="table table-bordered table-striped mt-3">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Order No</th>
                    <th>User</th>
                    <th>Total (₹)</th>
                    <th>Status</th>
                    <th>Payment</th>
                </tr>
            </thead>

            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ $order->total_amount }}</td>
                    <td>
                        <span class="badge bg-info">{{ $order->status }}</span>
                        <div class="mt-3 d-flex gap-2">

                            <!-- Show Shipping Button only if NOT delivered -->
                            @if($order->status != 'delivered')
                            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="shipping">
                                <button class="btn btn-primary"
                                    onclick="return confirm('Mark order as Shipping?')">
                                    Shipping
                                </button>
                            </form>
                            @endif

                            <!-- Show Delivered Button only if NOT delivered -->
                            @if($order->status != 'delivered')
                            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="delivered">
                                <button class="btn btn-success"
                                    onclick="return confirm('Mark order as Delivered & Paid?')">
                                    Delivered
                                </button>
                            </form>
                            @endif

                        </div>
                    </td>

                    <td>
                        <span class="badge bg-warning">{{ $order->payment_status }}</span>
                        <div class="mt-3">
                            <!-- Show Paid Button only if NOT delivered AND payment not paid -->
                            @if($order->status != 'delivered' && $order->payment_status != 'paid')
                            <form action="{{ route('admin.orders.markPaid', $order->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-success"
                                    onclick="return confirm('Mark payment as Paid?')">
                                    Paid
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>


                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $orders->links('pagination::bootstrap-5') }}
    </div>


</body>

</html>