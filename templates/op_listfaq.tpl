<div class="mod-page-header">
    <div class="mod-page-title-wrap">
        <h2 class="mod-page-title">SmartFAQ</h2>
        <span class="mod-badge-soft"><{$item_count|default:0}></span>
    </div>
    <div class="mod-page-actions">
        <a href="copysfaq.php" class="btn btn-outline-dark">
            <i class="fa fa-arrow-left" aria-hidden="true"></i> SmartFAQ
        </a>
        <form action="copysfaq.php" method="post" class="m-0">
            <input type="hidden" name="op" value="import_faq">
            <input type="hidden" name="categoryid" value="<{$categoryid|default:''}>">
            <{$token_html|default:''}>
            <button type="submit" class="btn btn-mod-primary">
                <i class="fa fa-cloud-download" aria-hidden="true"></i> Import All
            </button>
        </form>
    </div>
</div>

<table class="table table-hover"
    data-toggle="table"
    data-pagination="true"
    data-page-size="20"
    data-page-list="[10, 20, 50, 100, All]"
    data-search="true"
    data-mobile-responsive="true"
    data-sticky-header="true">
    <thead>
        <tr>
            <th scope="col" data-sortable="true">fqsn</th>
            <th scope="col" data-sortable="true">fcsn</th>
            <th scope="col" data-sortable="true">title</th>
            <th scope="col" data-sortable="true">sort</th>
            <th scope="col" data-sortable="true">uid</th>
            <th scope="col" data-sortable="true">post_date</th>
            <th scope="col">content</th>
            <th scope="col" data-sortable="true">enable</th>
            <th scope="col" data-sortable="true">counter</th>
        </tr>
    </thead>
    <tbody>
        <{foreach item=faq from=$all_content}>
            <tr>
                <td><{$faq.faqid}></td>
                <td><{$faq.categoryid}></td>
                <td><{$faq.question}></td>
                <td><{$faq.weight}></td>
                <td><{$faq.uid}></td>
                <td><{$faq.datesub}></td>
                <td><{$faq.answer}></td>
                <td>1</td>
                <td><{$faq.counter}></td>
            </tr>
        <{/foreach}>
    </tbody>
</table>
