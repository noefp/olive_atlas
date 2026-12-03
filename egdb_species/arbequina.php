<br>
<img class="float-right" style="z-index:0;height:150px" src="<?php echo $images_path.'/species/'.$sps_img ?>" >
<h1><?php echo $sps_subtitle ?></h1>
<h3 style="color:#666"><em><?php echo $sps_title ?></em></h3>
<a href="https://ihsm-bionas.uma.es/jbrowse_oliveatlas/index.html?data=data%2Farbequina&tracks=DNA%2Carbequina_gene_models" target="_blank" class="btn btn-info sps-btn" role="button">Genome Browser</a>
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
    'Arbequina' trees are adaptable to different conditions of climate and soil, although it does best in slightly alkaline soils (it is susceptible to iron chlorosis in very calcareous, waterlogged soils). It thrives in long, hot, dry summers, but is frost-hardy, salinity-tolerant and pest-resistant. It is susceptible to olive fruit fly and Verticillium wilt of olive (caused by <i>Verticillium dahliae</i>), and tolerant to Cercospora leaf spot (caused by <i>Pseudocercospora cladosporioides</i>) and olive knot. Its smaller cup, allows it to be cultivated under more high-density conditions than other olives. The cultivar is very productive and enters early into production (from the first half of November), being also self-fertile. The fruit does not ripen simultaneously, and has an average resistance to detachment. It has a high germination percentage, making it a common seedling tree for use as rootstock.
  </li>

  <li>
    <strong>Fruit biology:</strong>
    The fruit is highly aromatic, small, symmetrical and dark brown, with a rounded apex and a broad peduncular cavity. They are easy to harvest since the trees are low to the ground and allow for hand picking.
  </li>

  <li>
    <strong>Geographic production:</strong>
    'Arbequina' has recently become one of the dominant olive cultivars in the world. In Europe, it is mostly grown in Catalonia (Spain), but is also grown in Aragon, Valencian Community, and Andalusia, as well as California, Argentina, Chile, Australia and Azerbaijan.
  </li>

  <li>
    <strong>Gastronomy:</strong>
    'Arbequina' olives have one of the highest concentrations of oil, and are mostly used for olive oil production. The oil is sweet, fruity, and very mild in flavor, being low in polyphenols. The combination of low polyphenol levels and high levels of polyunsaturated fat means that it has relatively low stability and short shelf-life.
  </li>

  <li>
    <strong>Origin:</strong>
    It was first introduced to Spain from Palestine in the 17th century by the Duke of Medinaceli. This nobleman lived in the castle palace of Arbeca in Lleida (Catalonia, Spain), and the olive takes its name from this village.
  </li>
</ul>
<br>

<h3>Genome assembly stats</h3>
<p>
  Overall statistics on <em>O. europaea</em> subsp. <em>europaea</em> 'Arbequina' genome assembly published by <a href="https://doi.org/10.1038/s41438-021-00498-y" target="_blank">Rao et al. 2021</a>.
</p>
<?php include_once("arbequina_genome_table.php");?>
<sup>a</sup> BUSCO based on embryophyta_odb12 dataset
<br><br>

<h3>Taxonomy</h3>
<?php include_once("europaea_classification_table.php");?>
<br>
