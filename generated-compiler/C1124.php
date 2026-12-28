<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1124 {
public static function f1124($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l4 = 12;
do {
do {
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 11; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l5 = ord($__astroCompiler_M[$t2]);
$l6 = ($l5 + 4294967104) & 0xFFFFFFFF;
$l7 = (($l5 > 215)) ? (unpack('V', $__astroCompiler_M, $t1)[1]) : ((($l6 < 12)) ? $l6 : 12);
$l6 = ($l7 + $l2) & 0xFFFFFFFF;
$l8 = (int)(($l6 < $l7));
$t3 = $l8;
if ($t3) { break 1; }
do {
do {
do {
$t4 = ($l5 + 4294967080) & 0xFFFFFFFF;
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 3; } else { break 2; }
} while (false);
$t5 = C7148::f7148($l0);
$l4 = $t5;
} while (false);
$t6 = ($l6 <= $l4);
if ($t6) { break 3; }
} while (false);
do {
do {
$t7 = ($l6 < 13);
if ($t7) { break 1; }
$t8 = $l0 + 11; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) === 216);
if ($t9) { break 2; }
C1125::f1125(($l3 + 40) & 0xFFFFFFFF, $l0);
$t10 = $l3 + 40; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l3 + 44; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C2713::f2713(($l3 + 52) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t10)[1], unpack('V', $__astroCompiler_M, $t11)[1], $l2);
$t12 = $l3 + 52; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l5 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = ($l5 === 0);
if ($t13) { break 3; }
$t14 = $l3 + 56; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$l9 = unpack('P', $__astroCompiler_M, $t14)[1];
C1127::f1127($l0);
$t15 = $l0 + 4; $t16 = $l9; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l0; $t18 = $l5; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
break 4;
} while (false);
C1125::f1125(($l3 + 16) & 0xFFFFFFFF, $l0);
$t19 = $l3 + 64; $t20 = 0; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$t21 = $l3 + 71; $t22 = 0; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l3 + 20; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l5 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l3 + 75; $t25 = $l5 | 192; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255);
do {
$t26 = ($l5 === 0);
if ($t26) { break 1; }
$t27 = $l3 + 16; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
__copy($__astroCompiler_M, ($l3 + 64) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t27)[1], $l5);
} while (false);
C1127::f1127($l0);
$t28 = $l3 + 72; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l0 + 8; $t30 = unpack('V', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l3 + 64; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l0; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
break 3;
} while (false);
$l9 = __mul64($l7, 3);
$l5 = (((__shru64($l9, 32)) & 0xFFFFFFFF)) ? 2147483647 : ((($l9 & 0xFFFFFFFF)) >> (1 & 31));
$l4 = ($l8) ? 4294967295 : $l6;
C7144::f7144(($l3 + 32) & 0xFFFFFFFF, $l0, (($l5 > $l4)) ? $l5 : $l4);
$t34 = $l3 + 32; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = ((unpack('V', $__astroCompiler_M, $t34)[1]) === 0);
if ($t35) { break 2; }
C1125::f1125(($l3 + 24) & 0xFFFFFFFF, $l0);
$t36 = $l3 + 24; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l3 + 28; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
C2713::f2713(($l3 + 52) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t36)[1], unpack('V', $__astroCompiler_M, $t37)[1], $l2);
$t38 = $l3 + 52; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l5 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = ($l5 === 0);
if ($t39) { break 1; }
$t40 = $l3 + 56; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$l9 = unpack('P', $__astroCompiler_M, $t40)[1];
C1127::f1127($l0);
$t41 = $l0 + 4; $t42 = $l9; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l0; $t44 = $l5; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
break 2;
} while (false);
C7126::f7126(1098936);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7133::f7133(($l3 + 8) & 0xFFFFFFFF, $l0);
$t45 = $l3 + 8; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l3 + 12; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
C2411::f2411($l3, $l7, $l6, unpack('V', $__astroCompiler_M, $t45)[1], unpack('V', $__astroCompiler_M, $t46)[1], 1098952);
$t47 = $l3; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = $l3 + 4; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
C3376::f3376(unpack('V', $__astroCompiler_M, $t47)[1], unpack('V', $__astroCompiler_M, $t48)[1], $l1, $l2, 1098968);
C7134::f7134($l0, $l6);
} while (false);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
