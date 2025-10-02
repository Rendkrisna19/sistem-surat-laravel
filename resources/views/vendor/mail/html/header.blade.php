<tr>
  <td class="header">
    <a href="{{ $url }}" style="display:inline-block;">
      <img
        src="{{ isset($message) ? $message->embed(public_path('images/logo-email.png')) : asset('images/logo-email.png') }}"
        alt="Surat System Logo"
        class="logo"
        style="height:40px;"
      >
    </a>
  </td>
</tr>
