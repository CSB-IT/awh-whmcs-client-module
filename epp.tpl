<div class="card">
    <div class="card-body">
        <h3 class="card-title">{lang key='domaingeteppcode'}</h3>

        <p>{lang key='domaingeteppcodeexplanation'}</p>

        {if $error}
            {include file="$template/includes/alert.tpl" level="error" message="{lang key='domaingeteppcodefailure'} {$error}"}
        {elseif $eppcode}
            {if $eppcode == 'SENT_TO_REGISTRANT'}
                {include file="$template/includes/alert.tpl" level="success" message="{lang key='domaingeteppcodeemailconfirmation'}"}
            {else}
                {include file="$template/includes/alert.tpl" level="info" message="{lang key='domaingeteppcodeis'} {$eppcode}"}
            {/if}
        {/if}

        {if $cancel_success }
            {include file="$template/includes/alert.tpl" level="success" message="{lang key='awh_epp_cancelled'}"}
        {/if}

        {if $status != 'DRAFT'}
            {if $eppcode}
                <form action="" enctype="multipart/form-data" method="POST">
                    <input type="hidden" name="token" value="{$token}" />
                    <button name="task" value="cancel" class="btn btn-primary">{lang key='awh_epp_cancel'}</button>
                </form>
            {elseif !$error}
                <form action="" enctype="multipart/form-data" method="POST">
                    <input type="hidden" name="token" value="{$token}" />
                    <button name="task" value="getcode" class="btn btn-primary">{lang key='awh_epp_request'}</button>
                </form>
            {/if}
        {/if}

    </div>
</div>
