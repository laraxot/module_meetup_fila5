<?php

declare(strict_types=1);

namespace Modules\Meetup\Providers\Filament;

use Modules\Xot\Providers\Filament\XotBasePanelProvider;

/**
 * Pannello organizzatori (`/meetup/admin`).
 *
 * @see Modules/Meetup/docs/back-office-panels.md
 */
class AdminPanelProvider extends XotBasePanelProvider
{
    protected string $module = 'Meetup';

    /**
     * Campanella delle notifiche (prima iscrizione, evento quasi pieno o pieno) sempre accesa in questo pannello,
     * qualunque sia `xra.disable_database_notifications` per gli altri: le notifiche all'organizzatore stanno qui.
     *
     * @see Modules/Meetup/docs/back-office-panels.md
     */
    #[\Override]
    protected function hasDatabaseNotifications(): bool
    {
        return true;
    }
}
