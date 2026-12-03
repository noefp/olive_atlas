<br>
<img class="float-right" style="z-index:0;height:150px" src="<?php echo $images_path.'/species/'.$sps_img ?>" >
<h1><?php echo $sps_subtitle ?></h1>
<h3 style="color:#666"><em><?php echo $sps_title ?></em></h3>
<a href="https://ihsm-bionas.uma.es/jbrowse_oliveatlas/index.html?data=data/frantoio&tracks=DNA%2Cfrantoio_gene_models" target="_blank" class="btn btn-info sps-btn" role="button">Genome Browser</a>
<a href="/easy_gdb/tools/blast/blast_input.php" class="btn btn-info sps-btn" role="button">BLAST</a>
<a href="/easy_gdb/tools/fasta_download.php" class="btn btn-info sps-btn" role="button">Sequence Extraction</a>
<a href="/easy_gdb/tools/annot_input_list.php" class="btn btn-info sps-btn" role="button">Annotation Extraction</a>
<a href="/easy_gdb/downloads.php" target="_blank" class="btn btn-info sps-btn" role="button">Downloads</a>
<br style="clear:both"/>

<p>
  The Mediterranean olive tree (<i>Olea europaea</i> L. subsp. <i>europaea</i>) is one of the earliest cultivated fruit trees of the Mediterranean basin. There are two taxonomic varieties: var. <i>sylvestris</i> (the wild olive, also known as oleaster) and var. <i>europaea</i> for cultivated forms.
</p>

<ul>
  <li>
    <strong>Agronomic characteristics:</strong>
    'Frantoio' is a cultivar with high and consistent productivity, also valued for its adaptability to different soil and climate conditions. It has a good rooting capacity. It is a rustic variety with good productivity, given that it is an early and abundant producer. The flowering period is mid-season, and the flowers have a low rate of ovary abortion. It is self-fertile. It is susceptible to olive scab (caused by <i>Spilocaea oleagina</i>), olive knot, olive fruit fly, and is cold-sensitive, but it is resistant to Verticillium wilt of olive (caused by <i>Verticillium dahliae</i>).
  </li>

  <li>
    <strong>Fruit biology:</strong>
    The fruits are small-to-medium in size, elliptical and slightly asymmetric in shape, maturing from green to a dark purple-black in late autumn. Ripening is scalar and late. Mechanical harvesting is effective since they have moderate resistance to detachment.
  </li>

  <li>
    <strong>Geographic production:</strong>
    It is mostly grown in the Tuscany region and other parts of Italy, but is also grown in Castilla-La Mancha (Spain) and in Baeza (Jaén, Spain).
  </li>

  <li>
    <strong>Gastronomy:</strong>
    'Frantoio' is not considered a suitable cultivar for table olives, being more suitable for oil production. It produces medium-size fruit with medium to high oil content. This cultivar is prized for producing oils that are particularly fruity, with bitter and spicy notes, and that has excellent organoleptic characteristics and a great stability.
  </li>

  <li>
    <strong>Origin:</strong>
    The 'Frantoio' olive grove originates from Italy, specifically from the Tuscany region, and its name literally means "oil mill" in Italian.
  </li>
</ul>
<br>

<h3>Genome assembly stats</h3>
<p>
  Overall statistics on <em>O. europaea</em> subsp. <em>europaea</em> 'Frantoio' genome assembly published by <a href="https://doi.org/10.1038/s41597-025-05363-4" target="_blank">Sebastiani et al. 2025</a>.
</p>
<?php include_once("frantoio_genome_table.php");?>
<sup>a</sup> BUSCO based on embryophyta_odb12 dataset
<br><br>

<h3>Taxonomy</h3>
<?php include_once("europaea_classification_table.php");?>
<br>
