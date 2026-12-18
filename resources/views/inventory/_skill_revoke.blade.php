@php
    $skillSelect = App\Models\Skill\Skill::find($tag->getData()['skill_opt'])
        ->where('is_visible', 1)
        ->where('is_backend', 0)
        ->pluck('name', 'id');
@endphp
<li class="list-group-item">
    <a class="card-title h5 collapse-title" data-toggle="collapse" href="#redeemSkill">Use Set Reset Item</a>
    <div id="redeemSkill" class="collapse">
        {!! Form::hidden('tag', $tag->tag) !!}

        <p>
            This item will reset the level of the selected character's skill(s). Consuming this item is not reversible.
        </p>
        <div class="form-group">
            {!! Form::label('skill_character_id', 'Characters') !!} {!! add_help('Select Character') !!}
            {!! Form::select('skill_character_id', $user->characters->pluck('fullName', 'id', 'image'), null, ['class' => 'form-control default skill-select']) !!}
        </div>

        <!-- RESET Skill -->
        <div>
            @if ($tag->getData()['grant_type'] == App\Enums\Skill\ItemGrantType::ALL->value || count($tag->getData()['rewards']) == 1)
                <p class="mb-0"><strong>Skill:</strong></p>
            @else
                <p class="mb-0"><strong>Skills from Pool:</strong></p>
            @endif

            @include('inventory.skill_item_components._loot_pool', ['loot_pool' => $tag->getData()['rewards']])

            @if ($tag->getData()['grant_type'] == App\Enums\Skill\ItemGrantType::SELECTOR->value && count($tag->getData()['rewards']) > 1)
                <div class="form-group">
                    {!! Form::label('selected_skill', 'Select Skill') !!} {!! add_help('Select the skill affect you would like to reset on this character') !!}
                    {!! Form::select('selected_skill', $skillSelect, null, ['class' => 'form-control default skill-select']) !!}
                </div>
            @endif
            @if ($tag->getData()['skill_item_type'] == App\Enums\Skill\ItemType::REVOKE->value)
                <!-- REVOKE Skill -->
                <p><strong>This item will remove the skill from your character regardless of the current level.</strong></p>
            @else
                <p><strong>This item will reset the skill level of your character to lv 1 regardless of the current level.</strong></p>
            @endif
        </div>

        <div class="text-right">
            {!! Form::button('Redeem Item', ['class' => 'btn btn-primary', 'name' => 'action', 'value' => 'act', 'type' => 'submit']) !!}
        </div>
    </div>
</li>

@include('inventory.skill_item_components._post_skill', ['tag' => $tag])
