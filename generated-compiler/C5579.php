<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5579 {
public static function f5579($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
$t0 = $l0 + 32; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 3);
if ($t1) { break 1; }
$t2 = $l0 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) <= 1);
if ($t3) { break 1; }
$t4 = 0 + 1148448; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = $l2 + 16; $t6 = unpack('P', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = 0 + 1148440; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l2 + 8; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l2 + 28; $t11 = $l1; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 24; $t13 = ($l2 + 8) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
C5658::f5658($l0, ($l2 + 24) & 0xFFFFFFFF);
C5879::f5879(($l2 + 8) & 0xFFFFFFFF);
} while (false);
C5931::f5931($l2, ($l0 + 8) & 0xFFFFFFFF);
$t14 = $l2 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t14)[1]), 48);
$l4 = 0;
$t15 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l0 = unpack('V', $__astroCompiler_M, $t15)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t16 = ($l3 === 0);
if ($t16) { break 1; }
$l5 = $l4 & 1;
$t17 = (($l0 + 44) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l4 = ord($__astroCompiler_M[$t17]);
$t18 = ($l5 === 0);
if ($t18) { break 3; }
$t19 = (($l4 & 1) === 0);
if ($t19) { break 2; }
break 3;
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
$l4 = 1;
$t20 = (($l0 + 36) & 0xFFFFFFFF); if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = unpack('V', $__astroCompiler_M, $t20)[1];
if ($t21) { break 1; }
$t22 = (($l0 + 4) & 0xFFFFFFFF); if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l5 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l0; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l6 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = C5396::f5396(1152484, 4, 1152488, 57);
$t25 = C6877::f6877($t24, $l6, $l5);
C5648::f5648($l1, $t25);
} while (false);
$l0 = ($l0 + 48) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967248) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
