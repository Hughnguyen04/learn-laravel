<h1>View Tin Tức</h1>

<form action="/tin-tuc" method="POST">
    @csrf
    <!-- @method('PUT') -->
    <input type="text" name="fullname" placeholder="Nhập họ tên">
    <button type="submit">Gửi</button>
</form>