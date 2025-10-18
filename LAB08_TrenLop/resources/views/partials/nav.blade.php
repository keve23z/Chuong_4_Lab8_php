<nav style="padding:12px;background:#111827;color:white;display:flex;gap:20px">
    <!-- <a href="{{ url('/') }}" style="color:#fff">Trang chủ</a> -->
    <a href="{{ route('products.index') }}" style="color:#fff">Product</a>
    <a href="{{ route('students.index') }}" style="color:#fff">Student</a>
    <a href="{{ route('users.index') }}" style="color:#fff">User</a>
    <a href="{{ route('products.expensiveProducts') }}" style="color:#fff">Expensive Products</a>
    <a href="{{ route('categories.categoryWithProductCount') }}" style="color:#fff">Category with Product Count</a>
    <a href="{{ route('students.with_count') }}" style="color:#fff">Student with Course Count</a>
</nav>
