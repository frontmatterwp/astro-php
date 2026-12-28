<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C863 {
public static function f863($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
$t2 = $l1 + 33; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 448; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 258; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
C790::f790($l0, $l1, ((ord($__astroCompiler_M[$t2])) & (((ord($__astroCompiler_M[$t3])) ^ 4294967295) | (ord($__astroCompiler_M[$t4])))) & 1);
do {
do {
do {
do {
$t5 = $l1 + 32; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ord($__astroCompiler_M[$t5]);
if ($t6) { break 1; }
$l3 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l3, 1083986, 2);
$t7 = $l1 + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t7)[1]) + 24) & 0xFFFFFFFF);
$t8 = $l2 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = ((unpack('V', $__astroCompiler_M, $t8)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t9 = $l2 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t10 = ($l1 === 0);
if ($t10) { break 3; }
C919::f919($l0, $l4);
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t11 = $l1 + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C5931::f5931($l2, ((unpack('V', $__astroCompiler_M, $t11)[1]) + 24) & 0xFFFFFFFF);
$t12 = $l2 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = ((unpack('V', $__astroCompiler_M, $t12)[1]) === 0);
if ($t13) { break 3; }
$t14 = $l2; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l1 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = ($l1 === 0);
if ($t15) { break 3; }
$t16 = $l1; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ((ord($__astroCompiler_M[$t16])) !== 6);
if ($t17) { break 3; }
$t18 = $l0 + 448; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = ord($__astroCompiler_M[$t18]);
if ($t19) { break 2; }
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
C917::f917($l0, ((unpack('V', $__astroCompiler_M, $t20)[1]) + 8) & 0xFFFFFFFF);
break 3;
} while (false);
C11382::f11382($l3, 1083689, 1);
break 2;
} while (false);
$l4 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l4, 1083705, 1);
$t21 = $l1 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C917::f917($l0, ((unpack('V', $__astroCompiler_M, $t21)[1]) + 8) & 0xFFFFFFFF);
C11382::f11382($l4, 1080236, 1);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
