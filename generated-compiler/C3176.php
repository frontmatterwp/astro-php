<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3176 {
public static function f3176($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 352; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
C2770::f2770(($l2 + 24) & 0xFFFFFFFF, $l3, 0, 0);
$t1 = $l2 + 28; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
C1075::f1075(($l2 + 16) & 0xFFFFFFFF, $l0, $l1);
$t2 = $l2 + 20; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = C2782::f2782($l3, 0, 0, 7, unpack('V', $__astroCompiler_M, $t2)[1]);
C1154::f1154(($l2 + 32) & 0xFFFFFFFF, $l3, 64, $t3);
C1096::f1096(($l2 + 8) & 0xFFFFFFFF, $l3, 0, 0, 9, $l4, ($l2 + 32) & 0xFFFFFFFF);
$t4 = $l2 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
