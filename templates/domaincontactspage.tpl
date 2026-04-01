<!-- Field templates-->
<div style="display: none;" id="ngdrrhuDCFields">

    <div class="disclaimer">
        <p class="alert alert-primary">{lang key='awh_orderForm_domaincontactdisclaimer'}</p>
    </div>

    <select name="domaincontactidentifiertype" class="field form-control">
        <option value="" disabled>{lang key='awh_domaincontactidentifiertype'}</option>
        {foreach $identityOptions as $identityOptionName => $identityOptionLabel}
        <option value="{$identityOptionName}">{$identityOptionLabel}</option>
        {/foreach}
    </select>

    <input name="domaincontactidentifierexpirationdate" class="field form-control" type="text"
        onfocus="(this.type='date')" onblur="(this.type='text')"
        placeholder="{lang key='awh_domaincontactidentifierexpirationdate'}">

    <input type="text" name="domaincontactidentifiernumber" class="field form-control"
        placeholder="{lang key='awh_domaincontactidentifiernumber'}">

</div>

<script src="{\App::getSystemURL()}modules/registrars/awh/assets/domaincontactspage.js"></script>