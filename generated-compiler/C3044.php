<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3044 {
public static function f3044($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l2 = 0;
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 9; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } else { break 9; }
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) === 0);
if ($t4) { break 3; }
break 7;
} while (false);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('V', $__astroCompiler_M, $t5)[1];
C5931::f5931(($l1 + 8) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$t6 = $l1 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = ((unpack('V', $__astroCompiler_M, $t6)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l0 = unpack('V', $__astroCompiler_M, $t7)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = ($l4 === 0);
if ($t8) { break 4; }
do {
$t9 = $l0; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) === 255);
if ($t10) { break 1; }
$t11 = C3044::f3044($l0);
$t12 = $t11;
if ($t12) { break 8; }
} while (false);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l0 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l0 = unpack('V', $__astroCompiler_M, $t13)[1];
break 3;
} while (false);
C5931::f5931($l1, ($l0 + 8) & 0xFFFFFFFF);
$t14 = $l1 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l0 = ((unpack('V', $__astroCompiler_M, $t14)[1]) << (5 & 31)) & 0xFFFFFFFF;
$t15 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l4 = unpack('V', $__astroCompiler_M, $t15)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l2 = (int)(($l0 !== 0));
$t16 = ($l0 === 0);
if ($t16) { break 6; }
$l0 = ($l0 + 4294967264) & 0xFFFFFFFF;
$l3 = ($l4 + 16) & 0xFFFFFFFF;
$l4 = ($l4 + 32) & 0xFFFFFFFF;
$t17 = C3044::f3044($l3);
$t18 = ($t17 === 0);
if ($t18) { continue 1; }
break 6;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l3 + 24; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l0 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = ($l0 === 0);
if ($t20) { break 4; }
} while (false);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 1;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
