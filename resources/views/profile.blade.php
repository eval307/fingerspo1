@extends('layouts.app')

@section('title', 'Profil Pengguna')

@section('content')
<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap');

  .profile-page {
    min-height: calc(100vh - var(--topbar-height, 56px));
    display: flex;
    align-items: flex-start;
    justify-content: center;
    padding: 48px 24px;
    font-family: 'DM Sans', sans-serif;
  }

  .profile-card {
    background: #fff;
    border-radius: 20px;
    width: 100%;
    max-width: 480px;
    box-shadow: 0 1px 3px rgba(0,0,0,.06), 0 8px 32px rgba(0,0,0,.06);
    overflow: hidden;
  }

  /* Header strip */
  .profile-header {
    background: #1a9de0;
    padding: 32px 32px 56px;
    position: relative;
  }
  .profile-header-label {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: rgba(255,255,255,.55);
  }
  .profile-header-title {
    font-size: 20px;
    font-weight: 600;
    color: #fff;
    margin-top: 4px;
  }

  /* Avatar */
  .profile-avatar-wrap {
    position: absolute;
    bottom: -36px;
    left: 32px;
  }
  .profile-avatar {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    background: #e8f5fd;
    border: 3px solid #fff;
    box-shadow: 0 4px 16px rgba(0,0,0,.12);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    font-weight: 600;
    color: #1a9de0;
    overflow: hidden;
  }
  .profile-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  /* Body */
  .profile-body {
    padding: 56px 32px 32px;
  }

  /* Badge status */
  .profile-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f0fdf4;
    color: #16a34a;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: .5px;
    padding: 4px 10px;
    border-radius: 99px;
    margin-bottom: 20px;
  }
  .profile-badge::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    background: #22c55e;
  }

  /* Name */
  .profile-name {
    font-size: 22px;
    font-weight: 600;
    color: #0f172a;
    line-height: 1.2;
    margin-bottom: 4px;
  }
  .profile-email {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 28px;
  }

  /* Divider */
  .profile-divider {
    height: 1px;
    background: #f1f5f9;
    margin-bottom: 24px;
  }

  /* Fields */
  .profile-fields {
    display: flex;
    flex-direction: column;
    gap: 16px;
    margin-bottom: 28px;
  }
  .profile-field {
    display: flex;
    align-items: flex-start;
    gap: 12px;
  }
  .pf-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
    font-size: 13px;
    flex-shrink: 0;
    margin-top: 2px;
  }
  .pf-content {
    flex: 1;
  }
  .pf-label {
    font-size: 11px;
    font-weight: 500;
    color: #94a3b8;
    letter-spacing: .5px;
    text-transform: uppercase;
    margin-bottom: 2px;
  }
  .pf-value {
    font-size: 14px;
    font-weight: 500;
    color: #1e293b;
  }

  /* Account ID field */
  .profile-account-id {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }
  .paid-left {
    display: flex;
    flex-direction: column;
  }
  .paid-label {
    font-size: 10px;
    font-weight: 600;
    color: #94a3b8;
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-bottom: 3px;
  }
  .paid-value {
    font-family: 'DM Mono', monospace;
    font-size: 15px;
    font-weight: 500;
    color: #0f172a;
    letter-spacing: .5px;
  }
  .paid-copy {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: #fff;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    color: #64748b;
    font-size: 13px;
    transition: all .15s;
    flex-shrink: 0;
  }
  .paid-copy:hover {
    background: #1a9de0;
    border-color: #1a9de0;
    color: #fff;
  }
  .paid-copy.copied {
    background: #22c55e;
    border-color: #22c55e;
    color: #fff;
  }

  /* Footer actions */
  .profile-actions {
    display: flex;
    gap: 10px;
    margin-top: 24px;
  }
  .btn-profile-edit {
    flex: 1;
    padding: 11px 20px;
    background: #1a9de0;
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    font-family: 'DM Sans', sans-serif;
    cursor: pointer;
    transition: background .15s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    text-decoration: none;
  }
  .btn-profile-edit:hover { background: #1589c5; color: #fff; }
  .btn-profile-logout {
    padding: 11px 16px;
    background: #fff;
    color: #ef4444;
    border: 1px solid #fee2e2;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    font-family: 'DM Sans', sans-serif;
    cursor: pointer;
    transition: all .15s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    text-decoration: none;
  }
  .btn-profile-logout:hover { background: #fef2f2; }

  /* Animate in */
  .profile-card {
    animation: cardIn .35s cubic-bezier(.16,1,.3,1) both;
  }
  @keyframes cardIn {
    from { opacity:0; transform:translateY(16px); }
    to   { opacity:1; transform:translateY(0); }
  }
</style>

<div class="profile-page">
  <div class="profile-card">

    {{-- Header --}}
    <div class="profile-header">
      <div class="profile-header-label">Akun Saya</div>
      <div class="profile-header-title">Profil Pengguna</div>
      <div class="profile-avatar-wrap">
        <div class="profile-avatar">
          <img src="{{ asset('images/akmal.png') }}" alt="Akmal">
        </div>
      </div>
    </div>

    {{-- Body --}}
    <div class="profile-body">

      {{-- Status badge --}}
      <div class="profile-badge">{{ Auth::user()->role ?? 'Super Admin' }}</div>

      {{-- Nama & email --}}
      <div class="profile-name">{{ Auth::user()->name ?? 'Admin Demo' }}</div>
      <div class="profile-email">{{ Auth::user()->email ?? 'K1solusi@gmail.com' }}</div>

      <div class="profile-divider"></div>

      {{-- Field-field info --}}
      <div class="profile-fields">
        <div class="profile-field">
          <div class="pf-icon"><i class="bi bi-person"></i></div>
          <div class="pf-content">
            <div class="pf-label">Nama Lengkap</div>
            <div class="pf-value">{{ Auth::user()->name ?? 'Admin Klampis' }}</div>
          </div>
        </div>
        <div class="profile-field">
          <div class="pf-icon"><i class="bi bi-envelope"></i></div>
          <div class="pf-content">
            <div class="pf-label">Email</div>
            <div class="pf-value">{{ Auth::user()->email ?? 'K1Solusi@gmail.com' }}</div>
          </div>
        </div>
        <div class="profile-field">
          <div class="pf-icon"><i class="bi bi-shield-check"></i></div>
          <div class="pf-content">
            <div class="pf-label">Status</div>
            <div class="pf-value">{{ Auth::user()->role ?? 'Super Admin' }}</div>
          </div>
        </div>
      </div>

      {{-- Account ID --}}
      <div class="profile-account-id">
        <div class="paid-left">
          <div class="paid-label">Account ID</div>
          <div class="paid-value" id="accountId">{{ Auth::user()->account_id ?? 'FIO-0000-6064' }}</div>
        </div>
        <button class="paid-copy" id="copyBtn" onclick="copyAccountId()" title="Salin ID">
          <i class="bi bi-copy" id="copyIcon"></i>
        </button>
      </div>
    </div>
  </div>
</div>

<script>
function copyAccountId() {
  const val = document.getElementById('accountId').textContent.trim();
  navigator.clipboard.writeText(val).then(() => {
    const btn = document.getElementById('copyBtn');
    const icon = document.getElementById('copyIcon');
    btn.classList.add('copied');
    icon.className = 'bi bi-check2';
    setTimeout(() => {
      btn.classList.remove('copied');
      icon.className = 'bi bi-copy';
    }, 1800);
  });
}
</script>
@endsection
