<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5572 {
public static function f5572($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t1) { break 1; }
$t2 = C5568::f5568($l1);
C5573::f5573($l0, $t2);
break 2;
} while (false);
$t3 = C5569::f5569($l1);
$t4 = $t3 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$l1 = ($l4 + 8) & 0xFFFFFFFF;
do {
do {
$t5 = (($l3 & 255) !== 8);
if ($t5) { break 1; }
C5426::f5426($l0, 27, $l4);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l2 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l3 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l2 + 40; $t9 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 32; $t11 = 0; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 24; $t13 = 0; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l2 + 44; $t15 = ($l3 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t16 = C552::f552(($l2 + 24) & 0xFFFFFFFF);
$l1 = $t16;
$t17 = ($l1 === 0);
if ($t17) { break 2; }
C5574::f5574($l0, $l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = $l4 + 24; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l1 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = ($l1 === 0);
if ($t19) { break 2; }
C5575::f5575($l0, $l1);
break 2;
} while (false);
C5426::f5426($l0, 28, $l4);
C5931::f5931(($l2 + 16) & 0xFFFFFFFF, $l1);
$t20 = $l2 + 20; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l3 = ((unpack('V', $__astroCompiler_M, $t20)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t21 = $l2 + 16; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l1 = unpack('V', $__astroCompiler_M, $t21)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t22 = ($l3 === 0);
if ($t22) { break 1; }
$t23 = $l1 + 4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l5 = unpack('V', $__astroCompiler_M, $t23)[1];
do {
$t24 = $l1; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = ((ord($__astroCompiler_M[$t24])) !== 1);
if ($t25) { break 1; }
C5426::f5426($l0, 32, $l5);
C5553::f5553($l0, ($l5 + 8) & 0xFFFFFFFF);
C5574::f5574($l0, ($l5 + 16) & 0xFFFFFFFF);
C5445::f5445($l0);
break 3;
} while (false);
C5576::f5576($l0, $l5);
break 2;
} while (false);
$t26 = $l4 + 24; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l1 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = ($l1 === 0);
if ($t27) { break 3; }
C5575::f5575($l0, $l1);
break 3;
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5445::f5445($l0);
} while (false);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
