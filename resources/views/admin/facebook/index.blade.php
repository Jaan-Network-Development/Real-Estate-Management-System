@extends('layouts.admin')

@section('title', 'Facebook Publishing')

@section('content')
    <x-breadcrumb :items="['Admin', 'Marketing', 'Facebook Publishing']" />
    <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:24px;font-weight:600;letter-spacing:-0.01em;margin:0 0 20px;">Facebook Publishing</h1>

    <x-card style="margin-bottom:20px;display:flex;align-items:center;gap:12px;">
        <div style="width:40px;height:40px;border-radius:999px;background:#1D6FA5;flex-shrink:0;"></div>
        <div style="flex:1;">
            <div style="font-size:14px;font-weight:600;">{{ $account->page_name }}</div>
            <div style="font-size:12px;color:#808B86;">{{ number_format($account->follower_count) }} followers</div>
        </div>
        <x-badge :bg="$account->connected ? '#E7F3EC' : '#FDECEA'" :color="$account->connected ? '#157347' : '#B42318'">{{ $account->connected ? 'Connected' : 'Disconnected' }}</x-badge>
        <form method="POST" action="{{ route('admin.facebook.account.toggle') }}">
            @csrf
            <x-button variant="secondary" type="submit">{{ $account->connected ? 'Disconnect' : 'Connect' }}</x-button>
        </form>
    </x-card>

    <div style="display:grid;grid-template-columns:1.3fr 1fr;gap:16px;margin-bottom:24px;" x-data="{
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
                        <x-form.label for="caption">Caption</x-form.label>
                        <span style="font-size:12px;color:#808B86;" x-text="caption.length + ' / 500'"></span>
                    </div>
                    <x-form.textarea name="caption" :rows="5" maxlength="500" x-model="caption" required />
                </div>

                <div style="margin-top:16px;">
                    <x-form.label for="hashtags">Hashtags (comma separated)</x-form.label>
                    <x-form.input name="hashtags" placeholder="#SriLankaRealEstate, #JAANEstates" />
                </div>

                <div style="margin-top:16px;">
                    <x-form.label>Images</x-form.label>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <div style="width:60px;height:60px;border:2px dashed #CBD2CD;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#808B86;font-size:20px;">+</div>
                    </div>
                    <div style="font-size:11px;color:#808B86;margin-top:4px;">Image upload isn't wired to storage yet — posts publish with the linked property's cover photo.</div>
                </div>

                <div x-show="action === 'schedule'" x-cloak style="margin-top:16px;">
                    <x-form.label for="scheduled_at">Schedule for</x-form.label>
                    <x-form.input type="datetime-local" name="scheduled_at" :value="now()->addHour()->format('Y-m-d\TH:i')" />
                </div>

                <div style="margin-top:20px;display:flex;gap:10px;">
                    <input type="hidden" name="action" :value="action">
                    <x-button variant="primary" type="submit" @click="action = 'publish'">Publish now</x-button>
                    <x-button variant="secondary" type="submit" @click="action = 'schedule'">Schedule for later</x-button>
                </div>
            </form>
        </x-card>

        <x-card>
            <div style="font-size:15px;font-weight:600;margin-bottom:16px;">Preview</div>
            <div style="border:1px solid #E3E7E4;border-radius:10px;padding:14px;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;">
                    <div style="width:32px;height:32px;border-radius:999px;background:#1D6FA5;"></div>
                    <div>
                        <div style="font-size:13px;font-weight:600;">{{ $account->page_name }}</div>
                        <div style="font-size:11px;color:#808B86;">Just now</div>
                    </div>
                </div>
                <div style="font-size:13px;color:#0E1512;white-space:pre-wrap;margin-bottom:10px;" x-text="caption || 'Your caption preview will appear here…'"></div>
                <template x-if="property">
                    <div style="font-size:12px;color:#0B6B4F;font-weight:600;margin-bottom:10px;" x-text="property.title + ' — ' + property.price"></div>
                </template>
                <div style="height:160px;border-radius:8px;background:repeating-linear-gradient(45deg,#F0F2F1,#F0F2F1 10px,#E3E7E4 10px,#E3E7E4 20px);display:flex;align-items:center;justify-content:center;">
                    <span style="font-family:monospace;font-size:11px;color:#808B86;background:#FFFFFF;padding:2px 6px;border-radius:4px;">photo grid (1 image)</span>
                </div>
                <div style="display:flex;gap:16px;margin-top:10px;font-size:12px;color:#808B86;">
                    <span>Like</span><span>Comment</span><span>Share</span>
                </div>
            </div>
        </x-card>
    </div>

    <x-card style="padding:0;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:13px;">
            <thead>
                <tr style="text-align:left;color:#808B86;">
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Post</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Status</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Time</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;text-align:right;">Reach</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $post)
                    <tr style="border-bottom:1px solid #E3E7E4;">
                        <td style="padding:12px 16px;">
                            <div style="font-weight:600;">{{ $post->property->title ?? 'General post' }}</div>
                            <div style="font-size:12px;color:#808B86;">"{{ $post->captionSnippet() }}"</div>
                        </td>
                        <td style="padding:12px 16px;"><x-badge :bg="$post->statusColor()['bg']" :color="$post->statusColor()['text']">{{ ucfirst($post->status) }}</x-badge></td>
                        <td style="padding:12px 16px;color:#4A5450;white-space:nowrap;">{{ ($post->published_at ?? $post->scheduled_at)?->format('d M, H:i') ?? '—' }}</td>
                        <td class="num" style="padding:12px 16px;text-align:right;">{{ $post->reach ? number_format($post->reach) : '—' }}</td>
                        <td style="padding:12px 16px;">
                            <div style="display:flex;gap:10px;">
                                @if($post->status === 'scheduled')
                                    <form method="POST" action="{{ route('admin.facebook.publish', $post) }}"><input type="hidden" name="_token" value="{{ csrf_token() }}"><button type="submit" style="color:#157347;background:none;border:none;font-size:12px;font-weight:600;cursor:pointer;padding:0;">Publish now</button></form>
                                @endif
                                <form method="POST" action="{{ route('admin.facebook.destroy', $post) }}" onsubmit="return confirm('Remove this post?');"><input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="_method" value="DELETE"><button type="submit" style="color:#B42318;background:none;border:none;font-size:12px;font-weight:600;cursor:pointer;padding:0;">Remove</button></form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="padding:24px 16px;text-align:center;color:#808B86;">No posts yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-card>
@endsection
