<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2905 {
public static function f2905($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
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
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) + 4294967288) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } else { break 6; }
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
C5931::f5931($l1, ($l3 + 8) & 0xFFFFFFFF);
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l0 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l0 === 0);
if ($t4) { break 2; }
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = ((unpack('V', $__astroCompiler_M, $t5)[1]) << (3 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t6 = ($l4 === 0);
if ($t6) { break 3; }
do {
$t7 = $l0; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l5 = ord($__astroCompiler_M[$t7]);
$t8 = ($l5 === 255);
if ($t8) { break 1; }
do {
$t9 = ($l5 !== 16);
if ($t9) { break 1; }
$t10 = (($l0 + 4) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = C2905::f2905(((unpack('V', $__astroCompiler_M, $t10)[1]) + 8) & 0xFFFFFFFF);
$t12 = ($t11 === 0);
if ($t12) { break 2; }
break 7;
} while (false);
$t13 = C2041::f2041($l0);
$t14 = C2905::f2905($t13);
$t15 = $t14;
if ($t15) { break 6; }
} while (false);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = $l0 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l0 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l0 + 24; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = unpack('V', $__astroCompiler_M, $t17)[1];
if ($t18) { break 3; }
C5931::f5931(($l1 + 8) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF);
$t19 = $l1 + 12; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l0 = ((unpack('V', $__astroCompiler_M, $t19)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t20 = $l1 + 8; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l4 = unpack('V', $__astroCompiler_M, $t20)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l2 = (int)(($l0 !== 0));
$t21 = ($l0 === 0);
if ($t21) { break 5; }
do {
$t22 = $l4; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ((ord($__astroCompiler_M[$t22])) !== 1);
if ($t23) { break 1; }
do {
$t24 = (($l4 + 4) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l5 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l5 + 16; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ((ord($__astroCompiler_M[$t25])) !== 16);
if ($t26) { break 1; }
$t27 = $l5 + 20; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = C2905::f2905(((unpack('V', $__astroCompiler_M, $t27)[1]) + 8) & 0xFFFFFFFF);
$t29 = $t28;
if ($t29) { break 7; }
break 2;
} while (false);
$t30 = C2041::f2041(($l5 + 16) & 0xFFFFFFFF);
$t31 = C2905::f2905($t30);
$t32 = $t31;
if ($t32) { break 6; }
} while (false);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l0 = ($l0 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t33 = $l3 + 24; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l4 = unpack('V', $__astroCompiler_M, $t33)[1];
$l0 = ($l4 + 8) & 0xFFFFFFFF;
$t34 = $l4;
if ($t34) { continue 1; }
break 3;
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
