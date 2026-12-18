<div class="row mb-2">
    @if (count($loot_pool))
        <div class="col">
            <ul>
                @foreach ($loot_pool as $loot)
                    @php $skill = App\Models\Skill\Skill::find($loot->rewardable_id) @endphp
                    @if (!$skill->is_backend && $skill->is_visible)
                        <li>{!! $skill->displayName !!}
                            @if (isset($showXP))
                                +{!! $loot->quantity !!}xp
                            @endif
                            @if (isset($showLVL))
                                (Set to lv. {!! $loot->quantity !!})
                            @endif
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    @endif
</div>
