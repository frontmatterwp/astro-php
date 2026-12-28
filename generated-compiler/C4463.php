<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4463 {
public static function f4463($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C3646::f3646(($l3 + 16) & 0xFFFFFFFF, $l0);
$l4 = 1;
$t0 = $l3 + 12; $t1 = 1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
do {
do {
$t2 = $l0 + 296; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 109);
if ($t3) { break 1; }
C4031::f4031($l0);
$l4 = 2;
$l5 = 0;
break 2;
} while (false);
$t4 = C4454::f4454($l0);
$l5 = $t4;
} while (false);
C3735::f3735($l0, $l2, 1, 1);
$t5 = $l0 + 544; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 548; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l2 + 16; if ($t7 < 0 || $t7 + 2 > $__astroCompiler_N) __oob($t7);
$t8 = C4468::f4468(unpack('V', $__astroCompiler_M, $t5)[1], $l1, unpack('V', $__astroCompiler_M, $t6)[1], ($l3 + 12) & 0xFFFFFFFF, $l4, $l5, 0, ((ord($__astroCompiler_M[$t7]) | (ord($__astroCompiler_M[$t7 + 1]) << 8))) & 1);
$l0 = $t8;
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
