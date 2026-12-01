<x-ui.card variant="default">
    @if ($rateLimitError)
        <x-ui.alert variant="danger" class="mb-5">
            {{ $rateLimitError }}
        </x-ui.alert>
    @endif

    @if ($submitted)
        <x-ui.alert variant="success" title="Message transmis au cabinet">
            Merci pour votre message. L'équipe d'IFS Cabinet Conseil vous répondra dans les meilleurs délais ouvrés. Pour toute urgence DGI, contactez directement le {{ $cabinet['phone'] }}.
        </x-ui.alert>
    @else
        <form wire:submit="submit" class="space-y-4">
            <div class="hidden" aria-hidden="true">
                <label for="contact-website">Site web</label>
                <input id="contact-website" type="text" wire:model="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <x-ui.field name="nom" label="Nom & Prénom" placeholder="Ex. Koffi Mensah" :required="true" wire:model="nom" :error="$errors->first('nom')" />
                <x-ui.field name="telephone" label="Téléphone / WhatsApp" type="tel" placeholder="+229 01 ..." :required="true" wire:model="telephone" :error="$errors->first('telephone')" />
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <x-ui.field name="email" label="Email" type="email" placeholder="dirigeant@entreprise.bj" :required="true" wire:model="email" :error="$errors->first('email')" />
                <x-ui.field name="objet" label="Objet de la demande" placeholder="Ex. Conseil fiscal PME / Contrôle DGI" :required="true" wire:model="objet" :error="$errors->first('objet')" />
            </div>

            <x-ui.field name="message" label="Votre message" type="textarea" :rows="5" placeholder="Exposez votre contexte en toute confidentialité..." :required="true" wire:model="message" :error="$errors->first('message')" />

            <div class="pt-2">
                <x-ui.button type="submit" variant="accent" size="lg" icon="arrow-right" loadingTarget="submit">
                    Envoyer mon message
                </x-ui.button>
            </div>
        </form>
    @endif
</x-ui.card>
