<?php
namespace AstroPHP\Internal\Generated;
final class C739 {
public static function f739($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = (((((((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t1) { break 1; }
$t2 = $l1 + 298; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = (((ord($__astroPHP_M[$t2])) & 1) === 0);
if ($t3) { break 1; }
$t4 = $l1 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l10 = unpack('P', $__astroPHP_M, $t4)[1];
C150::f150($l1, ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l1 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151($l4, $l1);
$t8 = $l4; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l10 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l4 + 8; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 296; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l10; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
C537::f537($l4, $l1);
$t14 = $l1 + 288; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l10 = unpack('P', $__astroPHP_M, $t14)[1];
$l5 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
$l6 = ($l10 & 0xFFFFFFFF);
do {
$t15 = $l1 + 296; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = ((ord($__astroPHP_M[$t15])) === 109);
if ($t16) { break 1; }
C149::f149($l1, 109);
} while (false);
$t17 = $l1 + 292; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l1 + 548; $t19 = unpack('V', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
C151::f151(($l4 + 64) & 0xFFFFFFFF, $l1);
$t20 = $l4 + 64; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l10 = unpack('P', $__astroPHP_M, $t20)[1];
$t21 = $l4 + 72; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l1 + 296; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l1 + 288; $t25 = $l10; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
C191::f191(($l4 + 40) & 0xFFFFFFFF, $l1, 132, 100, $l6, $l5);
do {
$t26 = $l1 + 296; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = ((ord($__astroPHP_M[$t26])) === 132);
if ($t27) { break 1; }
C149::f149($l1, 132);
} while (false);
$t28 = $l1 + 292; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l1 + 548; $t30 = unpack('V', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
C151::f151(($l4 + 64) & 0xFFFFFFFF, $l1);
$t31 = $l4 + 64; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$l10 = unpack('P', $__astroPHP_M, $t31)[1];
$t32 = $l4 + 72; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = $l1 + 296; $t34 = unpack('P', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$t35 = $l1 + 288; $t36 = $l10; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l1 + 548; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l5 = unpack('V', $__astroPHP_M, $t37)[1];
do {
$t38 = $l3 + 16; if ($t38 < 0 || $t38 + 2 > $__astroPHP_N) __oob($t38);
$l7 = (ord($__astroPHP_M[$t38]) | (ord($__astroPHP_M[$t38 + 1]) << 8));
$t39 = (($l7 & 60926) === 0);
if ($t39) { break 1; }
C401::f401($l1, $l3, 513, 1);
} while (false);
do {
do {
$t40 = $l1 + 544; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l8 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l8 + 8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l3 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l3 + 16; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l9 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = ($l9 >= 76);
if ($t43) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l9 = (($l9 + 4294967220) & 0xFFFFFFFF) & 4294967292;
$t44 = $l3; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = ($l9 < (unpack('V', $__astroPHP_M, $t44)[1]));
if ($t45) { break 1; }
$t46 = $l3 + 16; $t47 = $l9; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$l1 = $l9;
} while (false);
$l3 = $l1;
$l1 = $l3;
do {
$t48 = $l3;
if ($t48) { break 1; }
$t49 = C1786::f1786($l8, 4, 76);
$l1 = $t49;
} while (false);
do {
$l1 = $l1;
$t50 = $l1;
if ($t50) { break 1; }
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t51 = $l1 + 4; $t52 = $l5; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l1; $t54 = $l2; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l4; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$t56 = $l1 + 8; $t57 = unpack('P', $__astroPHP_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
$t58 = $l1 + 40; $t59 = $l5; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l1 + 36; $t61 = $l6; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l1 + 68; $t63 = 4294967295; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l1 + 60; $t65 = 4294967295; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$t66 = $l1 + 73; $t67 = $l7 & 1; if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255);
$t68 = $l4 + 8; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
$t69 = $l1 + 16; $t70 = unpack('P', $__astroPHP_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
__st64($__astroPHP_M, $t69, $t70);
$t71 = $l4 + 16; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
$t72 = $l1 + 24; $t73 = unpack('P', $__astroPHP_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
__st64($__astroPHP_M, $t72, $t73);
$t74 = $l4 + 24; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = $l1 + 32; $t76 = unpack('V', $__astroPHP_M, $t74)[1]; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l4 + 40; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
$t78 = $l1 + 44; $t79 = unpack('P', $__astroPHP_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$t80 = $l1 + 72; $t81 = ($l7 >> (9 & 31)) & 1; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255);
$t82 = $l4 + 48; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
$t83 = $l1 + 52; $t84 = unpack('P', $__astroPHP_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
__st64($__astroPHP_M, $t83, $t84);
$t85 = $l0 + 4; $t86 = $l1; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l0; $t88 = 37; if ($t87 < 0 || $t87 + 1 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255);
$__astroPHP_G0 = ($l4 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
