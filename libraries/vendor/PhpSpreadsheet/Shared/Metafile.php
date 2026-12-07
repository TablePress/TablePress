<?php

namespace TablePress\PhpOffice\PhpSpreadsheet\Shared;

use GdImage;
use TablePress\PhpOffice\PhpSpreadsheet\Exception;
use Throwable;

/**
 * Helper for Windows Metafiles (WMF, EMF and EMF+), based on phpoffice/wmf.
 */
class Metafile
{
	const TYPE_WMF = 'wmf';
	const TYPE_EMF = 'emf';
	const TYPE_EMFPLUS = 'emf+';

	const MIMETYPE_WMF = 'image/x-wmf';
	const MIMETYPE_EMF = 'image/x-emf';

	/**
	 * Number of bytes needed to recognize a WMF or EMF header.
	 */
	private const HEADER_LENGTH = 88;

	/**
	 * Get the metafile type (TYPE_WMF, TYPE_EMF or TYPE_EMFPLUS) of some content, or null if it is not a metafile.
	 */
	public static function detect(string $content): ?string
	{
		return null;
	}

	/**
	 * Get the metafile type (TYPE_WMF, TYPE_EMF or TYPE_EMFPLUS) of a file, or null if it is not a metafile.
	 *
	 * Works with any path readable by file_get_contents, including zip:// paths.
	 */
	public static function detectFile(string $path): ?string
	{
		return null;
	}

	/**
	 * Get the file extension for a metafile type ("wmf" or "emf").
	 */
	public static function getExtension(string $type): string
	{
		return $type === self::TYPE_WMF ? 'wmf' : 'emf';
	}

	/**
	 * Get the mime type for a metafile type.
	 */
	public static function getMimeType(string $type): string
	{
		return $type === self::TYPE_WMF ? self::MIMETYPE_WMF : self::MIMETYPE_EMF;
	}

	/**
	 * Render a metafile as a GD image.
	 *
	 * @throws Exception
	 */
	public static function toGdImage(string $content): GdImage
	{
		throw new Exception('Unable to render metafile');
	}

	/**
	 * Render a metafile as PNG data.
	 *
	 * @throws Exception
	 */
	public static function toPng(string $content): string
	{
		return self::encodePng(self::toGdImage($content));
	}

	/**
	 * Render a metafile as a GD image, or null if it can not be rendered.
	 */
	public static function tryToGdImage(?string $content): ?GdImage
	{
		return null;
	}

	/**
	 * Render a metafile as PNG data, or null if it can not be rendered.
	 */
	public static function tryToPng(?string $content): ?string
	{
		return null;
	}

	private static function encodePng(GdImage $image): string
	{
		ob_start();
		imagepng($image);

		return (string) ob_get_clean();
	}
}
