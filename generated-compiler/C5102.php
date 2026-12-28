<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5102 {
public static function f5102($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
do {
$t0 = ($l1 < 17);
if ($t0) { break 1; }
$l4 = (($l1 + 4294967295) & 0xFFFFFFFF) & 2147483632;
$l7 = 2611923443488327891;
$l8 = 1376283091369227076;
$l5 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l9 = $l8;
$t1 = ($l4 === $l5);
if ($t1) { break 2; }
$l6 = ($l0 + $l5) & 0xFFFFFFFF;
$t2 = (($l6 + 8) & 0xFFFFFFFF); if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l8 = (unpack('P', $__astroCompiler_M, $t2)[1]) ^ -6626703657320631856;
$t3 = $l6; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l7 = (unpack('P', $__astroCompiler_M, $t3)[1]) ^ $l7;
$l8 = (__rotl64((__mul64(($l8 & 4294967295), (__shru64($l7, 32)))), 32)) ^ (__mul64((__shru64($l8, 32)), ($l7 & 4294967295)));
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l7 = $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C799::f799(($l3 + 16) & 0xFFFFFFFF, ($l1 + 4294967280) & 0xFFFFFFFF, $l0, $l1, 1142540);
$t4 = $l3 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l5 <= 7);
if ($t5) { break 3; }
$t6 = ($l5 <= 15);
if ($t6) { break 4; }
$t7 = $l3 + 16; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l5 + 8; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l8 = (unpack('P', $__astroCompiler_M, $t8)[1]) ^ $l9;
$t9 = $l5; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$l7 = (unpack('P', $__astroCompiler_M, $t9)[1]) ^ $l7;
break 2;
} while (false);
do {
do {
do {
$t10 = ($l1 > 7);
if ($t10) { break 1; }
$t11 = ($l1 > 3);
if ($t11) { break 2; }
$t12 = $l1;
if ($t12) { break 3; }
$l7 = 2611923443488327891;
$l8 = 1376283091369227076;
break 4;
} while (false);
$t13 = $l0; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$l8 = unpack('P', $__astroCompiler_M, $t13)[1];
C799::f799($l3, ($l1 + 4294967288) & 0xFFFFFFFF, $l0, $l1, 1142620);
$t14 = $l3 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = ((unpack('V', $__astroCompiler_M, $t14)[1]) !== 8);
if ($t15) { break 6; }
$l7 = $l8 ^ 2611923443488327891;
$t16 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = (unpack('V', $__astroCompiler_M, $t16)[1]); if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$l8 = (unpack('P', $__astroCompiler_M, $t17)[1]) ^ 1376283091369227076;
break 3;
} while (false);
$t18 = $l0; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l8 = unpack('V', $__astroCompiler_M, $t18)[1];
C799::f799(($l3 + 8) & 0xFFFFFFFF, ($l1 + 4294967292) & 0xFFFFFFFF, $l0, $l1, 1142588);
$t19 = $l3 + 12; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = ((unpack('V', $__astroCompiler_M, $t19)[1]) !== 4);
if ($t20) { break 6; }
$l7 = $l8 ^ 2611923443488327891;
$t21 = $l3 + 8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = (unpack('V', $__astroCompiler_M, $t21)[1]); if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l8 = (unpack('V', $__astroCompiler_M, $t22)[1]) ^ 1376283091369227076;
break 2;
} while (false);
$t23 = (((($l0 + $l1) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF); if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = (($l0 + ($l1 >> (1 & 31))) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$l8 = (((ord($__astroCompiler_M[$t23])) << (8 & 63)) | (ord($__astroCompiler_M[$t24]))) ^ 1376283091369227076;
$t25 = $l0; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$l7 = (ord($__astroCompiler_M[$t25])) ^ 2611923443488327891;
} while (false);
$t26 = $l2; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l8 = ((__mul64(($l7 & 4294967295), (__shru64($l8, 32)))) ^ $l1) ^ (__rotl64((__mul64((__shru64($l7, 32)), ($l8 & 4294967295))), 32));
$t27 = $l2; $t28 = ((__mul32((((__mul32((((unpack('V', $__astroCompiler_M, $t26)[1]) + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), 2480367069)) + (((__shru64($l8, 32)) & 0xFFFFFFFF))) & 0xFFFFFFFF), 264118473)) + 1133410083) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
C11770::f11770(0, 8, $l5, 1142556);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(8, 16, $l5, 1142572);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11813::f11813(1142668, 43, ($l3 + 31) & 0xFFFFFFFF, 1142652, 1142636);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11813::f11813(1142668, 43, ($l3 + 31) & 0xFFFFFFFF, 1142652, 1142604);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
