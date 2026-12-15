<div class="container-fluid">

  <{if $show_error=='1'}>
    <{$error|default:''}>
    <div class="bg-light p-5 rounded-3 m-3">
      <h1><{$smarty.const._MA_TADFAQ_NO_SFAQ}></h1>
    </div>
  <{else}>
    <form action="copysfaq.php" method="post" class="float-end mb-2">
      <input type="hidden" name="op" value="copyfaq">
      <{$token_html|default:''}>
      <button type="submit" class="btn btn-lg btn-info"><i class="fa fa-file" aria-hidden="true"></i> copy all</button>
    </form>
    <table class="table table-striped table-bordered table-hover">
    <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">categoryid</th>
      <th scope="col">parentid</th>
      <th scope="col">name</th>
      <th scope="col">description</th>
      <th scope="col">total</th>
      <th scope="col">weight</th>
      <th scope="col">created</th>
      <th scope="col">tools</th>
      <th scope="col">FAQs</th>
    </tr>
    </thead>
    <tbody>

    <{foreach item=faq from=$all_content}>

    <tr>
      <td><{$faq.i}></td>
      <td><{$faq.categoryid}></td>
      <td><{$faq.parentid}></td>
      <td><{$faq.name|escape:'html'}></td>
      <td><{$faq.description|escape:'html'}></td>
      <td><{$faq.total}></td>
      <td><{$faq.weight}></td>
      <td><{$faq.created}></td>
      <td>
        <{if $faq.exist==0}>
        done
        <{elseif $faq.exist > 0}>
          <a href="copysfaq.php?op=listfaq&categoryid=<{$faq.categoryid}>" class="btn <{if $faq.exist > 0 and $faq.faq_number==0}>btn-danger<{else}>btn-info<{/if}> d-inline-flex align-items-center justify-content-center" style="min-width: 44px; min-height: 44px;"><{$faq.exist}> FAQs</a>
        <{else}>
          <form action="copysfaq.php" method="post" class="d-inline">
            <input type="hidden" name="op" value="copyfaq">
            <input type="hidden" name="categoryid" value="<{$faq.categoryid}>">
            <{$token_html|default:''}>
            <button type="submit" class="btn btn-primary d-inline-flex align-items-center justify-content-center" style="min-width: 44px; min-height: 44px;">copy</button>
          </form>
        <{/if}>
      </td>
      <td><{$faq.faq_number}></td>
      </tr>
    <{/foreach}>



    </tbody>

    </table>
  <{/if}>
</div>