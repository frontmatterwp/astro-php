<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11777 {
public static function f11777($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = 0;
$l2 = (($l0 < 65024)) ? 0 : 6;
$t0 = $l2;
$l2 = ($l2 + 3) & 0xFFFFFFFF;
$t1 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1263684; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = (($l0 < ((unpack('V', $__astroCompiler_M, $t1)[1]) & 2097151))) ? $t0 : $l2;
$t2 = $l2;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t3 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1263684; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = (($l0 < ((unpack('V', $__astroCompiler_M, $t3)[1]) & 2097151))) ? $t2 : $l2;
$t4 = $l2;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t5 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1263684; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l2 = (($l0 < ((unpack('V', $__astroCompiler_M, $t5)[1]) & 2097151))) ? $t4 : $l2;
$t6 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1263684; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = ((unpack('V', $__astroCompiler_M, $t6)[1]) << (11 & 31)) & 0xFFFFFFFF;
$l4 = ($l0 << (11 & 31)) & 0xFFFFFFFF;
$l3 = (((((int)(($l3 === $l4))) + ((int)(($l3 < $l4)))) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$l2 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$l5 = ($l2 + 1263684) & 0xFFFFFFFF;
$t7 = $l2 + 1263684; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l2 = (unpack('V', $__astroCompiler_M, $t7)[1]) >> (21 & 31);
$l4 = 35;
do {
do {
$t8 = ($l3 > 10);
if ($t8) { break 1; }
$t9 = $l5 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = (unpack('V', $__astroCompiler_M, $t9)[1]) >> (21 & 31);
$t10 = ($l3 === 0);
if ($t10) { break 2; }
} while (false);
$t11 = (($l5 + 4294967292) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l1 = (unpack('V', $__astroCompiler_M, $t11)[1]) & 2097151;
} while (false);
do {
$t12 = ((($l4 + ($l2 ^ 4294967295)) & 0xFFFFFFFF) === 0);
if ($t12) { break 1; }
$l3 = ($l0 - $l1) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l0 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t13 = (($l2 + 1257152) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l0 = ($l0 + (ord($__astroCompiler_M[$t13]))) & 0xFFFFFFFF;
$t14 = ($l0 > $l3);
if ($t14) { break 2; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t15 = ($l4 !== $l2);
if ($t15) { continue 1; }
break;
}
} while (false);
return $l2 & 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
