<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5236 {
public static function f5236($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l2; $t1 = 34; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$l5 = ($l2 + 1) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t2 = ($l1 > 15);
if ($t2) { break 1; }
$t3 = $l4 + 8; $t4 = 0; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
$t5 = $l4; $t6 = 0; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t7 = ($l1 === 0);
if ($t7) { break 1; }
do {
$t8 = ($l1 === 0);
if ($t8) { break 1; }
__copy($__astroCompiler_M, $l4, $l0, $l1);
} while (false);
C5237::f5237(($l4 + 16) & 0xFFFFFFFF, $l4);
$t9 = $l4 + 24; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l5 + 8; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l4 + 16; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l5; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l4 + 56; $t16 = 2242545357980376863; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l4 + 48; $t18 = 2242545357980376863; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l4 + 72; $t20 = 6655295901103053916; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$t21 = $l4 + 64; $t22 = 6655295901103053916; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l4 + 88; $t24 = 2459565876494606882; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l4 + 80; $t26 = 2459565876494606882; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
C5238::f5238(($l4 + 112) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
C5239::f5239(($l4 + 128) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF);
C5240::f5240(($l4 + 96) & 0xFFFFFFFF, ($l4 + 112) & 0xFFFFFFFF, ($l4 + 128) & 0xFFFFFFFF);
C5239::f5239(($l4 + 128) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF, ($l4 + 80) & 0xFFFFFFFF);
C5240::f5240(($l4 + 112) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF, ($l4 + 128) & 0xFFFFFFFF);
$t27 = C5241::f5241(($l4 + 112) & 0xFFFFFFFF);
$l6 = $t27 & (((4294967295 << (($l1 & 15) & 31)) & 0xFFFFFFFF) ^ 4294967295);
$t28 = $l6;
if ($t28) { break 2; }
$l5 = ($l5 + $l1) & 0xFFFFFFFF;
} while (false);
$t29 = $l5; $t30 = 34; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255);
$__astroCompiler_G0 = ($l4 + 144) & 0xFFFFFFFF;
$s0 = ((($l5 - $l2) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
return $s0;
} while (false);
$l6 = __ctz32($l6);
$l5 = ($l5 + $l6) & 0xFFFFFFFF;
$l7 = ($l0 + $l6) & 0xFFFFFFFF;
$l8 = ($l7 + 1) & 0xFFFFFFFF;
$l6 = (($l6 ^ 4294967295) + $l1) & 0xFFFFFFFF;
$t31 = $l7; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$l7 = ord($__astroCompiler_M[$t31]);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l1 = __mul32(($l7 & 255), 9);
$t32 = $l1 + 1145441; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l5; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l1 + 1145440; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$l5 = ($l5 + (ord($__astroCompiler_M[$t35]))) & 0xFFFFFFFF;
do {
$t36 = $l6;
if ($t36) { break 1; }
$l1 = $l6;
$l0 = $l8;
continue 3;
} while (false);
$t37 = $l8; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$l7 = ord($__astroCompiler_M[$t37]);
$l1 = $l6;
$l0 = $l8;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t38 = $l7 + 1147744; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$t39 = ((ord($__astroCompiler_M[$t38])) === 0);
if ($t39) { continue 2; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5237::f5237(($l4 + 32) & 0xFFFFFFFF, $l0);
$t40 = $l4 + 40; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l5 + 8; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l4 + 32; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l5; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l4 + 56; $t47 = 2242545357980376863; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l4 + 48; $t49 = 2242545357980376863; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l4 + 72; $t51 = 6655295901103053916; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l4 + 64; $t53 = 6655295901103053916; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l4 + 88; $t55 = 2459565876494606882; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$t56 = $l4 + 80; $t57 = 2459565876494606882; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
C5238::f5238(($l4 + 112) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
C5239::f5239(($l4 + 128) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF);
C5240::f5240(($l4 + 96) & 0xFFFFFFFF, ($l4 + 112) & 0xFFFFFFFF, ($l4 + 128) & 0xFFFFFFFF);
C5239::f5239(($l4 + 128) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF, ($l4 + 80) & 0xFFFFFFFF);
C5240::f5240(($l4 + 112) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF, ($l4 + 128) & 0xFFFFFFFF);
do {
$t58 = C5241::f5241(($l4 + 112) & 0xFFFFFFFF);
$l6 = $t58;
$t59 = (($l6 & 65535) === 0);
if ($t59) { break 1; }
$l6 = __ctz32($l6);
$l5 = ($l5 + $l6) & 0xFFFFFFFF;
$l1 = ($l1 - $l6) & 0xFFFFFFFF;
$l8 = ($l0 + $l6) & 0xFFFFFFFF;
$l6 = ($l8 + 1) & 0xFFFFFFFF;
$t60 = $l8; if ($t60 < 0 || $t60 + 1 > $__astroCompiler_N) __oob($t60);
$l8 = ord($__astroCompiler_M[$t60]);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l8 = __mul32(($l8 & 255), 9);
$t61 = $l8 + 1145441; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
$t62 = $l5; $t63 = unpack('P', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
__st64($__astroCompiler_M, $t62, $t63);
$t64 = $l8 + 1145440; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$l5 = ($l5 + (ord($__astroCompiler_M[$t64]))) & 0xFFFFFFFF;
do {
$t65 = ($l1 !== 1);
if ($t65) { break 1; }
$l1 = 0;
$l0 = $l6;
continue 4;
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t66 = $l6; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$l8 = ord($__astroCompiler_M[$t66]);
$l0 = $l6;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t67 = $l8 + 1147744; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$t68 = ((ord($__astroCompiler_M[$t67])) === 0);
if ($t68) { continue 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = ($l0 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967280) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
