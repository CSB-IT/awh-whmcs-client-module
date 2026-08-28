{if !empty($notifications)}

{include file="$template/includes/tablelist.tpl" tableName="ISZTNotifications" noSortColumns="-1"}

<script>
    jQuery(document).ready(function () {
        var table = jQuery('#tableISZTNotifications').show().DataTable();

        {if $orderby == 'date'}
            table.order(0, '{$sort|escape:'htmlall'}');
        {elseif $orderby == 'subject'}
            table.order(1, '{$sort|escape:'htmlall'}');
        {/if}
        table.draw();
        jQuery('#tableLoading').hide();
    });
</script>

<div class="table-container clearfix">
    <table id="tableISZTNotifications" class="table table-list w-hidden">
        <thead>
            <tr>
                <th>{lang key='clientareaemailsdate'}</th>
                <th>{lang key='clientareaemailssubject'}</th>
            </tr>
        </thead>
        <tbody>
            {foreach $notifications as $notification}
                <tr>
                    <td class="text-center">{\WHMCS\Carbon::parse($notification['createdAt'])|escape:'htmlall'}</td>
                    <td>{$notification['subject']|escape:'htmlall'}</td>
                </tr>
            {/foreach}
        </tbody>
    </table>
    <div class="text-center" id="tableLoading">
        <p><i class="fas fa-spinner fa-spin"></i> {lang key='loading'}</p>
    </div>
</div>
{/if}