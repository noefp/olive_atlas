<br>
<img class="float-right" style="z-index:0;height:150px" src="<?php echo $images_path.'/species/'.$sps_img ?>" >
<h1><?php echo $sps_subtitle ?></h1>
<h3 style="color:#666"><em><?php echo $sps_title ?></em></h3>
<a href="https://ihsm-bionas.uma.es/jbrowse_oliveatlas/index.html?data=data/farga&tracks=DNA%2Cfarga_gene_models" target="_blank" class="btn btn-info sps-btn" role="button">Genome Browser</a>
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
    They are trees with an open and robust appearance, that has high, alternating yields, and blossom and ripens early to offer small-medium sized olives. This cultivar is vigorous and cold-hardy. It is susceptible to olive scab (caused by <i>Spilocaea oleagina</i>), olive fruit fly, anthracnose and Verticillium wilt of olive (caused by <i>Verticillium dahliae</i>), and tolerant to olive knot. The fruit has a high retention force, which, together with the large size of the trees, makes both manual and mechanical harvesting difficult. It is an early cultivar, whose optimum harvesting time can be mid-October. 'Farga' is also important for the maintenance of the cultural landscape.
  </li>

  <li>
    <strong>Fruit biology:</strong>
    The fruit is elongated and slightly asymmetrical, hard to harvest, ripens early, and the veraison process starts from the apical to the basal zone giving each fruit its characteristic two-tone green-and-black color.
  </li>

  <li>
    <strong>Geographic production:</strong>
    It is grown mainly in the provinces of Castellón, Tarragona and Lleida (Spain).
  </li>

  <li>
    <strong>Gastronomy:</strong>
    The olives have a good quality, high oil content with medium stability, but this is difficult to extract. Its extra virgin olive oils are characterized by their intense, fruity and sweet flavour, very little spicy and not at all bitter.
  </li>

  <li>
    <strong>Origin:</strong>
    'Farga' is autochthonous from the Maestrazgo region (Castellón, Spain), which constitute a reserve of millenary trees. The regions of Baix Maestrat and Plana Alta (Castellón, Spain), and southern Tarragona (Catalonia, Spain), are home to the world's largest concentration of millennial olive trees, with more than 5000 trees recorded, constituting a genetic reservoir of unquestionable value for olive cultivation. The oldest known living 'Farga' tree is the Farga de l'Arión, located near Ulldecona (Tarragona, Spain), which dates back to 314 AD, during the reign of the Roman Emperor Constantine I.
  </li>
</ul>
<br>

<h3>Genome assembly stats</h3>
<p>
  Overall statistics on <em>O. europaea</em> subsp. <em>europaea</em> 'Farga' genome assembly published by <a href="https://doi.org/10.1186/s12915-020-00881-6" target="_blank">Julca et al. 2020</a>.
</p>
<?php include_once("farga_genome_table.php");?>
<sup>a</sup> BUSCO based on embryophyta_odb12 dataset
<br><br>

<h3>Taxonomy</h3>
<?php include_once("europaea_classification_table.php");?>
<br>
