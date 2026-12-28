<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C882 {
public static function f882($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C5931::f5931(($l1 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t0)[1]) + 20) & 0xFFFFFFFF);
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t3 = ($l2 === 0);
if ($t3) { break 2; }
do {
do {
$t4 = $l0; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ord($__astroCompiler_M[$t4]);
if ($t5) { break 1; }
$t6 = (($l0 + 4) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C844::f844(($l1 + 20) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t6)[1]) + 8) & 0xFFFFFFFF);
$t7 = C631::f631(($l1 + 20) & 0xFFFFFFFF, 1087436);
$t8 = $t7;
if ($t8) { break 2; }
$t9 = C631::f631(($l1 + 20) & 0xFFFFFFFF, 1087392);
$t10 = $t9;
if ($t10) { break 2; }
$t11 = C631::f631(($l1 + 20) & 0xFFFFFFFF, 1087400);
$t12 = $t11;
if ($t12) { break 2; }
C140::f140(($l1 + 20) & 0xFFFFFFFF);
} while (false);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
C140::f140(($l1 + 20) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
return (int)(($l2 === 0));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
