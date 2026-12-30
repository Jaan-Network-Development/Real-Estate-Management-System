@extends('layouts.admin')

@section('title', 'Facebook Publishing')

@section('content')
    <x-page-header title="Facebook Publishing" :crumbs="['Admin', 'Marketing', 'Facebook Publishing']" />

    <x-card style="margin-bottom:20px;display:flex;flex-wrap:wrap;align-items:center;gap:12px;">
        <div style="width:40px;height:40px;border-radius:999px;background:#155E8F;flex-shrink:0;"></div>
        <div style="flex:1;">
            <div style="font-size:14px;font-weight:600;">{{ $account->page_name }}</div>
            <div style="font-size:12px;color:#526071;">{{ number_format($account->follower_count) }} followers</div>
        </div>
        <x-badge :bg="$account->connected ? '#E7F3EC' : '#FDECEA'" :color="$account->connected ? '#157347' : '#B42318'">{{ $account->connected ? 'Connected' : 'Disconnected' }}</x-badge>
        <form method="POST" action="{{ route('admin.facebook.account.toggle') }}">
            @csrf
            <x-button variant="secondary" type="submit">{{ $account->connected ? 'Disconnect' : 'Connect' }}</x-button>
        </form>
    </x-card>

    <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)] gap-4" style="margin-bottom:24px;" x-data="{
        propertyId: '',
        caption: '',
        action: 'publish',
        get property() { return {{ \Illuminate\Support\Js::from($properties->map(fn ($p) => ['id' => $p->id, 'title' => $p->title, 'price' => $p->fullPrice()])) }}.find(p => p.id == this.propertyId) },
    }">
        <x-card>
            <div style="font-size:15px;font-weight:600;margin-bottom:16px;">Post composer</div>
            <form method="POST" action="{{ route('admin.facebook.store') }}">
                @csrf
                <x-form.label for="property_id">Property</x-form.label>
                <x-form.select name="property_id" x-model="propertyId" placeholder="— No property —" :options="$properties->pluck('title', 'id')" />

                <div style="margin-top:16px;">
                    <div style="display:flex;justify-content:space-between;">
                        <x-form.label for="caption" required>Caption</x-form.label>
                        <span style="font-size:12px;color:#526071;" x-text="caption.length + ' / 500'"></span>
                    </div>
                    <x-form.textarea name="caption" :rows="5" maxlength="500" x-model="caption" required />
                </div>

                <div style="margin-top:16px;">
                    <x-form.label for="hashtags">Hashtags (comma separated)</x-form.label>
                    <x-form.input name="hashtags" placeholder="#SriLankaRealEstate, #PropertyAgentPro" />
                </div>

                <div style="margin-top:16px;">
                    <x-form.label>Images</x-form.label>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <div style="width:60px;height:60px;border:2px dashed #64748B;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#526071;font-size:20px;">+</div>
                    </div>
                    <div style="font-size:11px;color:#526071;margin-top:4px;">Image upload isn't wired to storage yet — posts publish with the linked property's cover photo.</div>
                </div>

                <div x-show="action === 'schedule'" x-cloak style="margin-top:16px;">
                    <x-form.label for="scheduled_at">Schedule for</x-form.label>
                    <x-form.input type="datetime-local" name="scheduled_at" :value="now()->addHour()->format('Y-m-d\TH:i')" />
                </div>

                <div style="margin-top:20px;display:flex;flex-wrap:wrap;gap:10px;">
                    <input type="hidden" name="action" :value="action">
                    <x-button variant="primary" type="submit" @click="action = 'publish'">Publish now</x-button>
                    <x-button variant="secondary" type="submit" @click="action = 'schedule'">Schedule for later</x-button>
                </div>
            </form>
        </x-card>

        <x-card>
            <div style="font-size:15px;font-weight:600;margin-bottom:16px;">Preview</div>
            <div style="border:1px solid #D3DCE6;border-radius:10px;padding:14px;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;">
                    <div style="width:32px;height:32px;border-radius:999px;background:#155E8F;"></div>
                    <div>
                        <div style="font-size:13px;font-weight:600;">{{ $account->page_name }}</div>
                        <div style="font-size:11px;color:#526071;">Just now</div>
                    </div>
                </div>
                <div style="font-size:13px;color:#111827;white-space:pre-wrap;margin-bottom:10px;" x-text="caption || 'Your caption preview will appear here…'"></div>
                <template x-if="property">
                    <div style="font-size:12px;color:#0369A1;font-weight:600;margin-bottom:10px;" x-text="property.title + ' — ' + property.price"></div>
                </template>
                <div style="height:160px;border-radius:8px;background:repeating-linear-gradient(45deg,#E2E8F0,#E2E8F0 10px,#D3DCE6 10px,#D3DCE6 20px);display:flex;align-items:center;justify-content:center;">
                    <span style="font-family:monospace;font-size:11px;color:#526071;background:#FFFFFF;padding:2px 6px;border-radius:4px;">photo grid (1 image)</span>
                </div>
                <div style="display:flex;gap:16px;margin-top:10px;font-size:12px;color:#526071;">
                    <span>Like</span><span>Comment</span><span>Share</span>
                </div>
            </div>
        </x-card>
    </div>

    <x-card class="table-scroll" style="padding:0;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:13px;">
            <thead>
                <tr style="text-align:left;color:#526071;">
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Post</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Status</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Time</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;text-align:right;">Reach</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $post)
                    <tr style="border-bottom:1px solid #D3DCE6;">
                        <td style="padding:12px 16px;">
                            <div style="font-weight:600;">{{ $post->property->title ?? 'General post' }}</div>
                            <div style="font-size:12px;color:#526071;">"{{ $post->captionSnippet() }}"</div>
                        </td>
                        <td style="padding:12px 16px;"><x-badge :bg="$post->statusColor()['bg']" :color="$post->statusColor()['text']">{{ ucfirst($post->status) }}</x-badge></td>
                        <td style="padding:12px 16px;color:#334155;white-space:nowrap;">{{ ($post->published_at ?? $post->scheduled_at)?->format('d M, H:i') ?? '—' }}</td>
                        <td class="num" style="padding:12px 16px;text-align:right;">{{ $post->reach ? number_format($post->reach) : '—' }}</td>
                        <td style="padding:12px 16px;">
                            <div style="display:flex;gap:10px;">
                                @if($post->status === 'scheduled')
                                    <form method="POST" action="{{ route('admin.facebook.publish', $post) }}"><input type="hidden" name="_token" value="{{ csrf_token() }}"><button type="submit" class="pill-action" style="color:#157347;">Publish now</button></form>
                                @endif
                                <form method="POST" action="{{ route('admin.facebook.destroy', $post) }}" data-confirm="Remove this post?"><input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="_method" value="DELETE"><button type="submit" class="pill-action" style="color:#B42318;">Remove</button></form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="padding:24px 16px;text-align:center;color:#526071;">No posts yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-card>
@endsection
