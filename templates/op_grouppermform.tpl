<div class="mod-page-header">
    <div class="mod-page-title-wrap">
        <h2 class="mod-page-title"><{$smarty.const._MA_TADFAQ_ACCESS_POWER}> / <{$smarty.const._MA_TADFAQ_EDIT_POWER}></h2>
    </div>
</div>

<div class="mod-panel">
    <ul class="nav nav-tabs" id="grouppermform-tabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="perm-read-tab" data-bs-toggle="tab" data-bs-target="#tabs-1" type="button" role="tab" aria-controls="tabs-1" aria-selected="true">
                <{$smarty.const._MA_TADFAQ_SET_ACCESS_POWER}>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="perm-edit-tab" data-bs-toggle="tab" data-bs-target="#tabs-2" type="button" role="tab" aria-controls="tabs-2" aria-selected="false">
                <{$smarty.const._MA_TADFAQ_SET_EDIT_POWER}>
            </button>
        </li>
    </ul>

    <div class="tab-content mod-perm-box" id="grouppermform-tabs-content">
        <div class="tab-pane fade show active" id="tabs-1" role="tabpanel" aria-labelledby="perm-read-tab">
            <{$main1|default:''}>
        </div>
        <div class="tab-pane fade" id="tabs-2" role="tabpanel" aria-labelledby="perm-edit-tab">
            <{$main2|default:''}>
        </div>
    </div>
</div>
