<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3975 {
public static function f3975($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 8; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l2 + 12; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l3 = ($l1 + 152) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l4 = ord($__astroCompiler_M[$t7]);
$t8 = ($l4 === 0);
if ($t8) { break 1; }
$t9 = ($l4 === 107);
if ($t9) { break 1; }
$t10 = ($l4 === 130);
if ($t10) { break 1; }
$t11 = ($l4 === 141);
if ($t11) { break 1; }
$t12 = $l1 + 312; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = unpack('V', $__astroCompiler_M, $t12)[1];
if ($t13) { break 1; }
do {
do {
$t14 = ($l4 === 1);
if ($t14) { break 1; }
$t15 = ($l4 === 109);
if ($t15) { break 2; }
$t16 = ($l4 !== 160);
if ($t16) { break 6; }
} while (false);
$t17 = C3948::f3948($l3);
$t18 = $l2 + 16; $t19 = $t17; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
C3760::f3760(($l2 + 16) & 0xFFFFFFFF);
break 5;
} while (false);
C3985::f3985(($l2 + 16) & 0xFFFFFFFF, $l1);
$t20 = $l2 + 24; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ((ord($__astroCompiler_M[$t20])) === 132);
if ($t21) { break 2; }
C3985::f3985(($l2 + 16) & 0xFFFFFFFF, $l1);
$t22 = $l2 + 24; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ((ord($__astroCompiler_M[$t22])) === 102);
if ($t23) { break 3; }
do {
$t24 = C4624::f4624($l1);
$l4 = $t24;
$t25 = ($l4 === 0);
if ($t25) { break 1; }
C3555::f3555($l2, 0, $l4);
continue 7;
} while (false);
$l4 = 0;
$t26 = C4625::f4625($l1);
$l5 = $t26;
break 5;
} while (false);
$t27 = $l2 + 8; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l0 + 8; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l2; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l0; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
C3604::f3604($l1);
C3604::f3604($l1);
continue 4;
} while (false);
$l4 = 1;
$t33 = C4588::f4588($l1);
$l5 = $t33;
break 2;
} while (false);
$l4 = 0;
$t34 = C4614::f4614($l1);
$l5 = $t34;
} while (false);
C3555::f3555($l2, $l4, $l5);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
