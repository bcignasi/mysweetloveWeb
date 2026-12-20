<fieldset class="regalos-calendar" data-regalos-carrier-id="{$regalos_calendar_carrier_id|intval}">
  <legend class="h5">Fecha de entrega</legend>
  <p>Selecciona un día disponible para recibir el regalo.</p>
  <div class="regalos-calendar-months">
    {foreach from=$regalos_calendar_months item=month}
      <div class="regalos-calendar-month">
        <h6>{$month.name|escape:'htmlall':'UTF-8'}</h6>
        <div class="regalos-calendar-grid">
          {foreach from=['L','M','X','J','V','S','D'] item=weekday}
            <span class="regalos-calendar-weekday" aria-hidden="true">{$weekday}</span>
          {/foreach}
          {foreach from=$month.days item=day}
            {if !$day}
              <span aria-hidden="true"></span>
            {elseif $day.available}
              <label class="regalos-calendar-option">
                <input type="radio" name="regalos_delivery_date" value="{$day.date|escape:'htmlall':'UTF-8'}"
                  aria-label="{$day.label|escape:'htmlall':'UTF-8'}"{if $day.date == $regalos_selected_date} checked{/if}>
                <span>{$day.number}</span>
              </label>
            {else}
              <span class="regalos-calendar-unavailable" aria-label="{$day.label|escape:'htmlall':'UTF-8'}, no disponible">{$day.number}</span>
            {/if}
          {/foreach}
        </div>
      </div>
    {/foreach}
  </div>
  <p class="small mt-3 mb-0">Entrega en días laborables. Fechas y plazos de preparación de prueba.</p>
</fieldset>
