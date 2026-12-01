<div class="rounded-[var(--radius-card)] border border-line bg-bg p-5 sm:p-8 shadow-[var(--shadow-card)]">
    @if ($diagnosticScore !== null)
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-[var(--radius-control)] border border-primary/25 bg-tint-blue px-4 py-3 text-sm text-primary-hover">
            <span class="font-medium">
                Bilan Diagnostic #{{ $diagnostic_id }} rattaché :
                <strong class="font-sans">{{ $diagnosticScore }}/100</strong>
            </span>
            <span class="font-sans text-xs uppercase">Risque {{ $diagnosticRisque }}</span>
        </div>
    @endif

    @if ($rateLimitError)
        <x-ui.alert variant="danger" class="mb-5">
            {{ $rateLimitError }}
        </x-ui.alert>
    @endif

    @if ($submitted)
        <x-ui.alert variant="success" title="Demande de consultation enregistrée">
            Votre demande pour le <strong>{{ \Carbon\Carbon::parse($date_souhaitee)->format('d/m/Y') }}</strong> ({{ $creneau }}) a bien été transmise au secrétariat du Cabinet IFS SARL. Nous vous confirmons votre rendez-vous très rapidement par téléphone ou WhatsApp.
        </x-ui.alert>
    @else
        <form wire:submit="submit" class="space-y-4">
            <div class="hidden" aria-hidden="true">
                <label for="rdv-website">Site web</label>
                <input id="rdv-website" type="text" wire:model="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <x-ui.field name="nom_complet" label="Nom complet" placeholder="Ex. Koffi Mensah" :required="true" wire:model="nom_complet" :error="$errors->first('nom_complet')" />
                <x-ui.field name="telephone" label="Téléphone / WhatsApp" type="tel" placeholder="+229 01 ..." :required="true" wire:model="telephone" :error="$errors->first('telephone')" />
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <x-ui.field name="email" label="Adresse email" type="email" placeholder="contact@entreprise.bj" wire:model="email" :error="$errors->first('email')" />
                <x-ui.field name="pilier_ou_service" label="Besoin principal" type="select" :options="$servicesOptions" :required="true" wire:model="pilier_ou_service" :error="$errors->first('pilier_ou_service')" />
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <x-ui.field name="date_souhaitee" label="Date souhaitée (Lun–Sam)" type="date" :required="true" wire:model="date_souhaitee" :error="$errors->first('date_souhaitee')" />
                <x-ui.field
                    name="creneau"
                    label="Créneau préféré"
                    type="select"
                    :options="[
                        '08h30 - 10h30' => 'Matinée (08h30 – 10h30)',
                        '11h00 - 13h00' => 'Fin de matinée (11h00 – 13h00)',
                        '14h30 - 16h30' => 'Après-midi (14h30 – 16h30) — Lun–Ven',
                        '16h30 - 18h00' => 'Fin de journée (16h30 – 18h00) — Lun–Ven',
                    ]"
                    :required="true"
                    wire:model="creneau"
                    :error="$errors->first('creneau')"
                />
            </div>

            <x-ui.field name="message" label="Contexte ou message (optionnel)" type="textarea" :rows="3" placeholder="Décrivez brièvement votre besoin ou votre contexte..." wire:model="message" :error="$errors->first('message')" />

            <div class="pt-2">
                <x-ui.button type="submit" variant="accent" size="lg" icon="arrow-right" loadingTarget="submit" class="w-full sm:w-auto">
                    Confirmer ma demande de <span class="whitespace-nowrap">rendez-vous</span>
                </x-ui.button>
            </div>
        </form>
    @endif
</div>
