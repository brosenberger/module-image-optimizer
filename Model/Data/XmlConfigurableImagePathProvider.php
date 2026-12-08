<?php

namespace BroCode\ImageOptimizer\Model\Data;

use Magento\Framework\App\Filesystem\DirectoryList;

/**
 * Configurable image path provider, always based on the the Magento base path
 */
class XmlConfigurableImagePathProvider
{
    /**
     * @var array
     */
    private array $paths;

    /**
     * @var DirectoryList
     */
    private $directoryList;

    public function __construct(
        DirectoryList $directoryList,
        $paths = []
    ) {
        $this->directoryList = $directoryList;
        $this->paths = $paths;
    }

    public function getImagePaths()
    {
        foreach ($this->paths as $path) {
            yield $this->directoryList->getRoot() . DIRECTORY_SEPARATOR . $path;
        }
    }
}
