<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C325 {
public static function f325($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 4096) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$l4 = ($l1 - ($l1 >> (1 & 31))) & 0xFFFFFFFF;
$l5 = (($l1 < 666666)) ? $l1 : 666666;
$l4 = (($l4 > $l5)) ? $l4 : $l5;
$t0 = ($l4 < 342);
if ($t0) { break 1; }
C326::f326($l3, $l4);
$t1 = $l3 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l3 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C327::f327($l0, $l1, ((unpack('V', $__astroCompiler_M, $t1)[1]) + (__mul32($l4, 12))) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t3)[1]) - $l4) & 0xFFFFFFFF, (int)(($l1 < 65)), $l2);
C154::f154($l3);
break 2;
} while (false);
C327::f327($l0, $l1, $l3, 341, (int)(($l1 < 65)), $l2);
} while (false);
$__astroCompiler_G0 = ($l3 + 4096) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
