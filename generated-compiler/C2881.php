<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2881 {
public static function f2881($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$l2 = ($l0 + 224) & 0xFFFFFFFF;
C3427::f3427(($l1 + 16) & 0xFFFFFFFF, $l2);
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 24; $t2 = unpack('P', $__astroCompiler_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t3 = C2882::f2882(($l1 + 24) & 0xFFFFFFFF);
$l3 = $t3;
$t4 = ($l3 === 0);
if ($t4) { break 2; }
$t5 = C2721::f2721($l2, $l3);
$l3 = $t5;
$l4 = $l3 & 8;
$t6 = (($l3 & 65535) < 2);
if ($t6) { continue 1; }
$t7 = $l4;
if ($t7) { continue 1; }
break;
}
$l2 = 1;
do {
$t8 = (($l3 & 64) === 0);
if ($t8) { break 1; }
C3449::f3449(($l1 + 8) & 0xFFFFFFFF, ($l0 + 340) & 0xFFFFFFFF);
$t9 = $l1 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l3 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l4 = unpack('V', $__astroCompiler_M, $t10)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t11 = ($l3 === $l4);
if ($t11) { break 2; }
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
$t12 = $l3; if ($t12 < 0 || $t12 + 2 > $__astroCompiler_N) __oob($t12);
$t13 = (((ord($__astroCompiler_M[$t12]) | (ord($__astroCompiler_M[$t12 + 1]) << 8))) !== 136);
if ($t13) { continue 1; }
break;
}
$t14 = (($l3 + 4) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = (unpack('V', $__astroCompiler_M, $t14)[1]) + 56; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l2 = (int)(((ord($__astroCompiler_M[$t15])) === 255));
} while (false);
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
C11753::f11753(1094512, 40, 1099300);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
