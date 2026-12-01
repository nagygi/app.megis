<div>
    <x-admin.page-header :title="$isEditing ? $team->name : __('admin.teams.create')" />

    <x-ui.card as="form" bordered padding="lg" wire:submit="save" class="flex flex-col gap-6 *:max-w-3xl">
        <x-form.input name="name" wire:model="name" :label="__('admin.teams.name')" required autofocus />
        <x-form.textarea name="description" wire:model="description" :label="__('admin.teams.description')" rows="3" />

        <fieldset class="flex flex-col gap-4">
            <legend class="mb-1 flex items-center gap-2 text-sm font-medium">
                {{ __('admin.teams.users') }}
                <x-ui.badge>{{ $members->count() }}</x-ui.badge>
            </legend>

            @unless ($hasOrganizationMembers)
                <p class="text-sm text-grey-700">{{ __('admin.teams.no_members') }}</p>
            @else
                <ul id="team-members" class="divide-y divide-grey-200 rounded-card border border-grey-250">
                    @forelse ($members as $member)
                        <li wire:key="team-member-{{ $member->user_id }}" class="flex flex-wrap items-center gap-x-4 gap-y-2 py-2 pr-2 pl-4">
                            <div class="min-w-0 flex-1">
                                <p class="flex flex-wrap items-center gap-2 font-semibold text-charcoal">
                                    {{ $member->user->name }}
                                    @if ($member->status === \App\Enums\MembershipStatus::Inactive)
                                        <x-admin.user-status status="inactive">{{ $member->status->label() }}</x-admin.user-status>
                                    @endif
                                </p>
                                @if ($member->user->name !== $member->user->email)
                                    <p class="text-sm break-all text-grey-700">{{ $member->user->email }}</p>
                                @endif
                            </div>
                            <x-form.toggle
                                name="leaderUserIds"
                                :id="'team-leader-'.$member->user_id"
                                :value="$member->user_id"
                                wire:model="leaderUserIds"
                                :label="__('admin.members.team_leader')"
                                :aria-label="__('admin.teams.leader_of', ['name' => $member->user->name])"
                            />
                            <x-ui.icon-button icon="close" :label="__('admin.teams.remove_member', ['name' => $member->user->name])" wire:click="removeMember({{ $member->user_id }})" />
                        </li>
                    @empty
                        <li class="px-4 py-3 text-sm text-grey-700">{{ __('admin.teams.no_team_members') }}</li>
                    @endforelse
                </ul>

                <x-admin.member-search
                    id="team-member"
                    :label="__('admin.teams.add_member')"
                    :help="__('admin.teams.members_help')"
                    :candidates="$candidates"
                    :has-candidates="$hasCandidates"
                    model="memberSearch"
                    add="addMember"
                    add-first="addFirstCandidate"
                />
            @endunless
        </fieldset>

        <div class="flex flex-wrap gap-3">
            <x-ui.button type="submit">{{ __('admin.common.save') }}</x-ui.button>
            <x-ui.button tone="outline" :href="route('admin.organizations.teams', $organization)">{{ __('admin.common.cancel') }}</x-ui.button>
        </div>
    </x-ui.card>
</div>
