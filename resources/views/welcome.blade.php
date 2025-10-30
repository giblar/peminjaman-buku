<form method="POST" action="{{ route('logout') }}" class="p-6 border-t border-blue-700">
  @csrf
  <button type="submit" class="w-full bg-red-600 hover:bg-red-700 py-2 rounded-md font-semibold transition">
      Logout
  </button>
</form>