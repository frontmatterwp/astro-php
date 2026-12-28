<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5234 {
public static function f5234($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = __add64((__mul64((__shru64((__mul64($l1, 109951163)), 40)), 4294957296)), $l1);
$l1 = __add64((__mul64(((__shru64((__mul64($l1, 5243)), 19)) & 545460846719), 65436)), $l1);
$l1 = __add64((__mul64(((__shru64((__mul64($l1, 103)), 10)) & 4222189076152335), 246)), $l1);
$l1 = ((($l1 << (56 & 63)) | (($l1 & 65280) << (40 & 63))) | ((($l1 & 16711680) << (24 & 63)) | (($l1 & 4278190080) << (8 & 63)))) | ((((__shru64($l1, 8)) & 4278190080) | ((__shru64($l1, 24)) & 16711680)) | (((__shru64($l1, 40)) & 65280) | (__shru64($l1, 56))));
$t0 = $l0; $t1 = $l1; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
__st64($__astroCompiler_M, $t0, $t1);
$t2 = $l0 + 8; $t3 = ((70 - (((__clz64((($l1 << (1 & 63)) | 1))) & 0xFFFFFFFF))) & 0xFFFFFFFF) >> (3 & 31); if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
