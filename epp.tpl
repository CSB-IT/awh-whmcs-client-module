<div class="card">
    <div class="card-body">
        <h3 class="card-title">{lang key='domaingeteppcode'}</h3>

        <p>{lang key='domaingeteppcodeexplanation'}</p>

        {if $error}
            {include file="$template/includes/alert.tpl" type="error" msg="<i class='fas fa-exclamation-triangle fa-fw'></i> {lang key='domaingeteppcodefailure'}"|cat:" "|cat:$error|escape:'htmlall'}
        {elseif $eppcode}
            {if $eppcode == 'SENT_TO_REGISTRANT'}
                {include file="$template/includes/alert.tpl" type="success" msg="<i class='fas fa-check fa-fw'></i> {lang key='domaingeteppcodeemailconfirmation'}"}
            {else}    
                {include file="$template/includes/alert.tpl" type="info" msg="<i class='fas fa-info-circle fa-fw'></i> {lang key='domaingeteppcodeis'}"|cat:" "|cat:$eppcode|escape:'htmlall'}
            {/if}
        {/if}

        {if $cancel_success }
            {include file="$template/includes/alert.tpl" type="success" msg="<i class='fas fa-check fa-fw'></i> Az EPP kód visszavonása megtörtént."}
        {/if}

        {if $status != 'DRAFT'} 
            {if $eppcode}
                <form action="" enctype="multipart/form-data" method="POST">
                    {generate_token}
                    <button name="task" value="cancel" class="btn btn-primary">EPP kód visszavonása</button>
                </form>
            {elseif !$error}
                <form action="" enctype="multipart/form-data" method="POST">
                    {generate_token}
                    <button name="task" value="getcode" class="btn btn-primary">EPP kód kérése</button>
                </form>
            {/if}
        {/if}

    </div>
</div>