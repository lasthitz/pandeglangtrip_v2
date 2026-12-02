The `kata-dasar.txt` dictionary is from [Sastrawi/Sastrawi](https://github.com/sastrawi/sastrawi), licensed under MIT.

It is stored with application resources because the Composer distribution may omit the package's ignored `data/kata-dasar.txt` file. `App\Services\IndonesianStemmer` loads this copy for CBF text normalization.
