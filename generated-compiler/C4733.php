<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4733 {
public static function f4733($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = C11418::f11418($l0);
$l3 = $t0;
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
do {
do {
do {
do {
do {
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l5 < 17);
if ($t3) { break 1; }
$l6 = (($l5 + 4294967295) & 0xFFFFFFFF) & 2147483632;
$l7 = 2611923443488327891;
$l8 = 1376283091369227076;
$l1 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l9 = $l8;
$t4 = ($l6 === $l1);
if ($t4) { break 2; }
$l0 = ($l4 + $l1) & 0xFFFFFFFF;
$t5 = (($l0 + 8) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$l8 = (unpack('P', $__astroCompiler_M, $t5)[1]) ^ -6626703657320631856;
$t6 = $l0; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l7 = (unpack('P', $__astroCompiler_M, $t6)[1]) ^ $l7;
$l8 = (__rotl64((__mul64(($l8 & 4294967295), (__shru64($l7, 32)))), 32)) ^ (__mul64((__shru64($l8, 32)), ($l7 & 4294967295)));
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$l7 = $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C799::f799(($l2 + 16) & 0xFFFFFFFF, ($l5 + 4294967280) & 0xFFFFFFFF, $l4, $l5, 1139944);
$t7 = $l2 + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l1 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l1 <= 7);
if ($t8) { break 3; }
$t9 = ($l1 <= 15);
if ($t9) { break 4; }
$t10 = $l2 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l1 + 8; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$l8 = (unpack('P', $__astroCompiler_M, $t11)[1]) ^ $l9;
$t12 = $l1; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$l7 = (unpack('P', $__astroCompiler_M, $t12)[1]) ^ $l7;
break 2;
} while (false);
do {
do {
do {
$t13 = ($l5 > 7);
if ($t13) { break 1; }
$t14 = ($l5 > 3);
if ($t14) { break 2; }
$t15 = $l5;
if ($t15) { break 3; }
$l7 = 2611923443488327891;
$l8 = 1376283091369227076;
break 4;
} while (false);
$t16 = $l4; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$l8 = unpack('P', $__astroCompiler_M, $t16)[1];
C799::f799($l2, ($l5 + 4294967288) & 0xFFFFFFFF, $l4, $l5, 1140024);
$t17 = $l2 + 4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = ((unpack('V', $__astroCompiler_M, $t17)[1]) !== 8);
if ($t18) { break 6; }
$l7 = $l8 ^ 2611923443488327891;
$t19 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = (unpack('V', $__astroCompiler_M, $t19)[1]); if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$l8 = (unpack('P', $__astroCompiler_M, $t20)[1]) ^ 1376283091369227076;
break 3;
} while (false);
$t21 = $l4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l8 = unpack('V', $__astroCompiler_M, $t21)[1];
C799::f799(($l2 + 8) & 0xFFFFFFFF, ($l5 + 4294967292) & 0xFFFFFFFF, $l4, $l5, 1139992);
$t22 = $l2 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = ((unpack('V', $__astroCompiler_M, $t22)[1]) !== 4);
if ($t23) { break 6; }
$l7 = $l8 ^ 2611923443488327891;
$t24 = $l2 + 8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = (unpack('V', $__astroCompiler_M, $t24)[1]); if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l8 = (unpack('V', $__astroCompiler_M, $t25)[1]) ^ 1376283091369227076;
break 2;
} while (false);
$t26 = (((($l4 + $l5) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF); if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$t27 = (($l4 + ($l5 >> (1 & 31))) & 0xFFFFFFFF); if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$l8 = (((ord($__astroCompiler_M[$t26])) << (8 & 63)) | (ord($__astroCompiler_M[$t27]))) ^ 1376283091369227076;
$t28 = $l4; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$l7 = (ord($__astroCompiler_M[$t28])) ^ 2611923443488327891;
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
$l8 = ((__mul64(($l7 & 4294967295), (__shru64($l8, 32)))) ^ $l5) ^ (__rotl64((__mul64((__shru64($l7, 32)), ($l8 & 4294967295))), 32));
$l1 = ((__mul32((((__mul32((($l3 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), 2480367069)) + (((__shru64($l8, 32)) & 0xFFFFFFFF))) & 0xFFFFFFFF), 264118473)) + 1133410083) & 0xFFFFFFFF;
$s0 = ((__rotl32($l1, 15)) ^ $l1);
return $s0;
} while (false);
C11770::f11770(0, 8, $l1, 1139960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(8, 16, $l1, 1139976);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11813::f11813(1140112, 43, ($l2 + 31) & 0xFFFFFFFF, 1140096, 1140040);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11813::f11813(1140112, 43, ($l2 + 31) & 0xFFFFFFFF, 1140096, 1140008);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
