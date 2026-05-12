@extends('admin.layouts.app')
@section('page_title', __('المحادثات'))

@section('content')
<div style="display:grid;grid-template-columns:300px 1fr;gap:0;border:1px solid var(--line);border-radius:16px;overflow:hidden;min-height:560px;background:rgba(17,28,58,0.5)">

  {{-- Conversations List --}}
  <div style="border-inline-end:1px solid var(--line);overflow-y:auto">
    <div style="padding:.85rem 1rem;border-bottom:1px solid var(--line);font-weight:600;display:flex;align-items:center;gap:.5rem">
      <x-icon name="chat" size="16" style="color:var(--y)" /> {{ __('المحادثات') }}
    </div>

    @isset($operators)
    @foreach($operators as $op)
    @php $conv = auth()->user()->conversations()->whereHas('users', fn($q)=>$q->where('user_id',$op->id))->first(); @endphp
    <a href="{{ $conv ? route('admin.chat.show', $conv) : route('admin.chat.start', $op) }}"
       style="display:flex;align-items:center;gap:.6rem;padding:.8rem 1rem;border-bottom:1px solid var(--line);text-decoration:none;color:var(--text);transition:background .15s;{{ isset($conversation) && $conv && $conversation->id==$conv->id ? 'background:rgba(255,199,38,0.06)' : '' }}"
       onmouseover="this.style.background='rgba(255,255,255,0.03)'" onmouseout="this.style.background='{{ isset($conversation) && $conv && $conversation->id==$conv->id ? 'rgba(255,199,38,0.06)' : '' }}'">
      <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--b),var(--c));display:grid;place-items:center;font-weight:700;font-size:13px;flex-shrink:0">{{ mb_substr($op->name,0,1) }}</div>
      <div style="flex:1;overflow:hidden">
        <div style="font-size:14px;font-weight:600">{{ $op->name }}</div>
        <div style="font-size:12px;color:var(--text-3);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $conv?->latestMessage?->body ?? __('ابدأ محادثة...') }}</div>
      </div>
      <span class="online-dot {{ $op->isOnline() ? 'on' : 'off' }}"></span>
    </a>
    @endforeach
    @endisset

    @if(isset($conversations))
    @foreach($conversations as $c)
    @php $other = $c->users->firstWhere('id','!=',auth()->id()); @endphp
    @if($other && (!isset($operators) || !$operators->contains('id',$other->id)))
    <a href="{{ route('admin.chat.show', $c) }}"
       style="display:flex;align-items:center;gap:.6rem;padding:.8rem 1rem;border-bottom:1px solid var(--line);text-decoration:none;color:var(--text);{{ isset($conversation) && $conversation->id==$c->id ? 'background:rgba(255,199,38,0.06)' : '' }}">
      <div style="width:36px;height:36px;border-radius:50%;background:var(--panel-2);display:grid;place-items:center;font-weight:700;font-size:13px;flex-shrink:0">{{ mb_substr($other->name,0,1) }}</div>
      <div style="flex:1;overflow:hidden">
        <div style="font-size:14px;font-weight:600">{{ $other->name }}</div>
        <div style="font-size:12px;color:var(--text-3);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $c->latestMessage?->body ?? '' }}</div>
      </div>
    </a>
    @endif
    @endforeach
    @endif
  </div>

  {{-- Chat Area --}}
  <div style="display:flex;flex-direction:column">
    @if(isset($conversation) && isset($messages))
    <div style="padding:.85rem 1rem;border-bottom:1px solid var(--line);font-weight:600;display:flex;align-items:center;gap:.5rem">
      @php $chatPartner = $conversation->users->firstWhere('id','!=',auth()->id()); @endphp
      {{ $chatPartner?->name ?? __('محادثة') }}
      <span class="online-dot {{ $chatPartner?->isOnline() ? 'on' : 'off' }}" style="margin-inline-start:.3rem"></span>
      <div style="margin-inline-start:auto">
        <form method="POST" action="{{ route('admin.chat.destroy', $conversation) }}" style="margin:0">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-danger btn-sm" style="padding:.3rem .5rem;font-size:11px" onclick="return confirm('{{ __('هل أنت متأكد من حذف هذه المحادثة؟') }}')">
            <x-icon name="trash" size="12" /> {{ __('حذف') }}
          </button>
        </form>
      </div>
    </div>
    <div style="flex:1;overflow-y:auto;padding:1rem;display:flex;flex-direction:column;gap:.6rem" id="chatMessages">
      @foreach($messages as $msg)
      <div style="max-width:70%;{{ $msg->sender_id==auth()->id() ? 'align-self:flex-end;background:rgba(255,199,38,0.1);border:1px solid rgba(255,199,38,0.2)' : 'align-self:flex-start;background:rgba(255,255,255,0.04);border:1px solid var(--line)' }};padding:.6rem .9rem;border-radius:12px">
        <div style="font-size:14px">{{ $msg->body }}</div>
        <div style="font-size:11px;color:var(--text-3);margin-top:.2rem">{{ $msg->created_at->format('H:i') }}</div>
      </div>
      @endforeach
    </div>
    <form method="POST" action="{{ route('admin.chat.send', $conversation) }}" style="padding:.85rem;border-top:1px solid var(--line);display:flex;gap:.6rem">
      @csrf
      <input name="body" class="form-input" style="flex:1;margin:0" placeholder="{{ __('اكتب رسالة...') }}" required autofocus>
      <button type="submit" class="btn btn-primary btn-sm">
        <x-icon name="send" size="14" /> {{ __('إرسال') }}
      </button>
    </form>
    @else
    <div style="flex:1;display:grid;place-items:center;color:var(--text-3);flex-direction:column;gap:.5rem">
      <x-icon name="chat" size="36" style="opacity:.3" />
      <span>{{ __('اختر محادثة أو ابدأ واحدة جديدة') }}</span>
    </div>
    @endif
  </div>
</div>
<script>const c=document.getElementById('chatMessages');if(c)c.scrollTop=c.scrollHeight;</script>
@endsection
