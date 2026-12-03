<br>
<img class="float-right" style="z-index:0;height:150px" src="<?php echo $images_path.'/species/'.$sps_img ?>" >
<h1><?php echo $sps_subtitle ?></h1>
<h3 style="color:#666"><em><?php echo $sps_title ?></em></h3>
<a href="https://ihsm-bionas.uma.es/jbrowse_oliveatlas/index.html?data=data/picual&tracks=DNA%2Cpicual_gene_models" target="_blank" class="btn btn-info sps-btn" role="button">Genome Browser</a>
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
    Early entry into production and high and constant productivity. Medium flowering time, early ripening and low resistance to detachment, which facilitates mechanized harvesting. Harvest typically starts in mid-November and continues into December, but it's often harvested early to ensure peak oil stability. It is tolerant to cold, salinity and excess of humidity in the soil. It is highly resistant to Peacock spot (caused by <i>Spilocaea oleaginea</i>), tolerant to olive leprosy (caused by <i>Phlyctema vagabunda</i>) and olive knot, but highly susceptible to Verticillium wilt of olive (caused by <i>Verticillium dahliae</i>), olive scab (caused by <i>Spilocaea oleagina</i>) and olive fruit fly. It is sensitive to drought and limestone soils, so it requires well-drained soils. It is self-fertile and produces vast amounts of pollen, making it an excellent universal pollenizer for other cultivars.
  </li>

  <li>
    <strong>Fruit biology:</strong>
    The fruits are medium-sized, ovals with a characteristic point, and yields a high oil content (up to 27% of its weight). They ripen from green to black.
  </li>

  <li>
    <strong>Geographic production:</strong>
    It is the world's most important and widespread cultivar for olive oil production. In Spain, the top producer, it covers almost 900,000 Has, as it accounts for 50% of the Spanish production and around 20% of the world production. Its production is centered in Spain in the Andalusian provinces of Jaén, with almost 91% of its plantation, Granada and Córdoba, and in the province of Badajoz. The tree's adaptability and high demand have led to its cultivation in other Mediterranean-style climates, including Australia, Argentina, California (USA), Morocco, New Zealand, and Egypt.
  </li>

  <li>
    <strong>Gastronomy:</strong>
    'Picual' olives have a very high oil yield and excellent flesh-to-pit ratio. Its oil is highly appreciated due to its natural chemical qualities, which give it exceptional thermal stability and extreme shelf life. Is is one of the most stable cultivars (resistance to oxidation), with the highest proportion of oleic acid, and rich in natural antioxidants (polyphenols). It is robust and intense, with a strong fruity taste. Features a medium to high bitterness and a pungent finish due to high polyphenol levels.
  </li>

  <li>
    <strong>Origin:</strong>
    'Picual' is a cultivar native to Spain, and it originates in Jaén. Its name comes from the Spanish word "pico" meaning "peak" which refers to the shape of the pointy tip of 'Picual' olives.
  </li>
</ul>
<br>

<h3>Genome assembly stats</h3>
<p>
  Overall statistics on <em>O. europaea</em> subsp. <em>europaea</em> 'Picual' genome assembly published by <a href="https://doi.org/10.1002/tpg2.20010" target="_blank">Jiménez-Ruiz et al. 2020</a>.
</p>
<?php include_once("picual_genome_table.php");?>
<sup>a</sup> BUSCO based on embryophyta_odb12 dataset
<br>
<sup>b</sup> Genome assembled at the scaffold level
<br>
<sup>c</sup> Reference genome for OliveAtlas Expression Atlas
<br><br>

<h3>Taxonomy</h3>
<?php include_once("europaea_classification_table.php");?>
<br>
