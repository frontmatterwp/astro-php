<?php
namespace AstroPHP\Internal\Generated;
final class C697 {
public static function f697($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = C617::f617(ord($__astroPHP_M[$t0]));
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = C229::f229($l1);
$t4 = $t3;
if ($t4) { break 2; }
} while (false);
$t5 = $l0 + 16; $t6 = 0; if ($t5 < 0 || $t5 + 2 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255);
$t7 = $l0; $t8 = 0; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
break 2;
} while (false);
$t9 = $l2 + 8; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2; $t12 = 4; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l1 + 544; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l2 + 12; $t15 = unpack('V', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$l3 = 0;
do {
$t16 = $l1 + 296; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = C617::f617(ord($__astroPHP_M[$t16]));
$t18 = ($t17 === 0);
if ($t18) { break 1; }
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
do {
$t19 = C229::f229($l1);
$t20 = $t19;
if ($t20) { break 1; }
$l3 = $l4;
break 3;
} while (false);
$t21 = $l1 + 288; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l5 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l1 + 296; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = C871::f871(unpack('V', $__astroPHP_M, $t22)[1]);
$l6 = $t23;
do {
$t24 = $l1 + 296; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$l3 = ((unpack('P', $__astroPHP_M, $t24)[1]) & 0xFFFFFFFF);
$t25 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t25) { break 1; }
$t26 = $l1 + 298; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = (((ord($__astroPHP_M[$t26])) & 1) === 0);
if ($t27) { break 1; }
$t28 = $l1 + 288; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$l9 = unpack('P', $__astroPHP_M, $t28)[1];
C150::f150($l1, ($l9 & 0xFFFFFFFF), ((__shru64($l9, 32)) & 0xFFFFFFFF));
} while (false);
$t29 = $l1 + 292; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l1 + 548; $t31 = unpack('V', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t32 = $l2 + 16; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$l9 = unpack('P', $__astroPHP_M, $t32)[1];
$t33 = $l2 + 24; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = $l1 + 296; $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l1 + 288; $t37 = $l9; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$t38 = $l1 + 548; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l7 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = C870::f870($l3);
$l8 = $t39;
$l3 = $l8;
do {
$t40 = (($l8 & 255) !== 255);
if ($t40) { break 1; }
C138::f138($l1);
$l3 = 0;
} while (false);
$t41 = $l2 + 24; $t42 = $l3; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255);
$t43 = $l2 + 20; $t44 = $l7; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l2 + 16; $t46 = $l5; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
C865::f865($l1, $l4, ($l2 + 16) & 0xFFFFFFFF);
do {
$t47 = $l2 + 4; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l2 + 8; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l3 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = ((unpack('V', $__astroPHP_M, $t47)[1]) !== $l3);
if ($t49) { break 1; }
$t50 = C869::f869($l2, $l3, 1);
$l3 = $t50 & 255;
$t51 = ($l3 === 2);
if ($t51) { break 1; }
C1790::f1790($l3 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t52 = $l2 + 24; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l3 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = $l2; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l2 + 4; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l5 = unpack('V', $__astroPHP_M, $t54)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t53)[1]) + (__mul32($l5, 12))) & 0xFFFFFFFF;
$t55 = $l2 + 16; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$t56 = $l7; $t57 = unpack('P', $__astroPHP_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
$t58 = $l7 + 8; $t59 = $l3; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l2 + 4; $t61 = ($l5 + 1) & 0xFFFFFFFF; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$l3 = $l6 | $l4;
$l4 = $l3;
$l3 = $l3;
$t62 = $l1 + 296; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$t63 = C617::f617(ord($__astroPHP_M[$t62]));
$t64 = $t63;
if ($t64) { continue 1; }
break;
}
} while (false);
$t65 = $l2 + 8; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
$t66 = $l0 + 8; $t67 = unpack('P', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
$t68 = $l2; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
$t69 = $l0; $t70 = unpack('P', $__astroPHP_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
__st64($__astroPHP_M, $t69, $t70);
$t71 = $l0 + 16; $t72 = $l3; if ($t71 < 0 || $t71 + 2 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
