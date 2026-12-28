<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4587 {
public static function f4587($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 8; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l2 + 12; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l3 = ord($__astroCompiler_M[$t7]);
$t8 = ($l3 === 0);
if ($t8) { break 2; }
$t9 = ($l3 === 107);
if ($t9) { break 2; }
$t10 = ($l3 === 130);
if ($t10) { break 2; }
$t11 = ($l3 === 141);
if ($t11) { break 2; }
$t12 = $l1 + 312; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = unpack('V', $__astroCompiler_M, $t12)[1];
if ($t13) { break 2; }
do {
do {
$t14 = ($l3 !== 109);
if ($t14) { break 1; }
C3985::f3985(($l2 + 16) & 0xFFFFFFFF, $l1);
do {
$t15 = $l2 + 24; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ((ord($__astroCompiler_M[$t15])) === 132);
if ($t16) { break 1; }
$t17 = C4588::f4588($l1);
$l4 = $t17;
break 3;
} while (false);
C3604::f3604($l1);
C3604::f3604($l1);
continue 3;
} while (false);
$t18 = C4584::f4584($l1);
$l4 = $t18;
} while (false);
C3555::f3555($l2, (int)(($l3 === 109)), $l4);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l2 + 8; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l0 + 8; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l2; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l0; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
